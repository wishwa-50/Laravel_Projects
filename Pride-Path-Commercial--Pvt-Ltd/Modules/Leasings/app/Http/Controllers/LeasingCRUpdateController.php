<?php

namespace Modules\Leasings\app\Http\Controllers;

use Carbon\Carbon;
use PHPUnit\Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Traits\CommonCRUDTrait;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Modules\Customer\app\Models\Customer;
use Modules\Leasings\app\Models\LeasingCRUpdate;
use Modules\Leasings\app\Models\LeasingLoanCode;
use Modules\Leasings\app\Models\LeasingFamilyDetail;
use Modules\Leasings\app\Models\LeasingVehicleDetail;
use Modules\Leasings\app\Models\LeasingFacilityDetail;

class LeasingCRUpdateController extends Controller
{
    use CommonCRUDTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = LeasingCRUpdate::with(
                    'facility',
                    'customer.vehicle_detail',
                    'customer.vehicle_detail.valuation_company',
                    'customer.vehicle_detail.supplier',
                    'customer.vehicle_detail.insurance_company',
                    'customer.vehicle_detail.supplier',
                    'customer.vehicle_detail.vehicle_model',
                    'customer.vehicle_detail.vehicle_make',
                    'customer.vehicle_detail.vehicle_type',
                    'customer'
                );
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->make(true);
            }
            return view('leasings::CR_Update.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('leasings::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $customerId = Customer::where('code', $request->customer_code)->pluck('id')->first();
            $facility = LeasingFacilityDetail::where('facility_code', $request->loan_code)->first();
            $input = $request->all();
            $input['customer_id'] = $customerId;
            $input['facility_id'] = $facility->id;
            if ($request->hasFile('original_cr')) {
                $file = $request->file('original_cr');

                $folderPath = 'Updated CR';

                if (!Storage::disk('public')->exists($folderPath)) {
                    Storage::disk('public')->makeDirectory($folderPath);
                }

                $dateTime = now()->format('Ymd_His');

                $fileName = str_replace('/', '_', $facility->facility_code) . '_' . $dateTime . '.' . $file->getClientOriginalExtension();

                $filePath = $file->storeAs($folderPath, $fileName, 'public');
            }

            $input['original_cr'] = $filePath;

            $updateCR = $this->commonCreate($input, LeasingCRUpdate::class);
            
            $facility->cr_book_status =  'updated';
            $facility->update();
            DB::commit();
            return response()->json(['message' => 'Leasing CR Update Created Successfully ', 'status' => true], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('leasings::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('leasings::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function get_customer_details(Request $request)
    {
        try {
            $customer = Customer::where('code', $request->code)->first();
            $facility = LeasingFacilityDetail::where('customer_id', $customer->id)->first();
            if ($facility->cr_book_status == 'updated') {
                return response()->json(['message' => 'Already CR Updated For This Customer', 'status' => true], 500);
            }
            $vehicleDetail = LeasingVehicleDetail::with('facility', 'vehicle_model', 'vehicle_model.make')->whereHas('facility', function ($q) use ($facility) {
                $q->where('facility_code', $facility->facility_code);
            })->first();
            return ['customer' => $customer, 'facility' => $facility, 'vehicle_detail' => $vehicleDetail];
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function cr_book_print_view(Request $request)
    {
        try {
            if ($request->ajax()) {

                $startDate = null;
                $endDate = null;
                if ($request->branch_id) {
                    if ($request->filled('to')) {
                        $dates = explode(' to ', $request->to);
                        if (count($dates) === 2) {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[1])->endOfDay();
                        } else {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[0])->endOfDay();
                        }
                    }
                    $query = LeasingCRUpdate::with(
                        'facility',
                        'customer.vehicle_detail',
                        'customer.vehicle_detail.valuation_company',
                        'customer.vehicle_detail.supplier',
                        'customer.vehicle_detail.insurance_company',
                        'customer.vehicle_detail.supplier',
                        'customer.vehicle_detail.vehicle_model',
                        'customer.vehicle_detail.vehicle_make',
                        'customer.vehicle_detail.vehicle_type',
                        'customer'
                    )->when($request->branch_id != 'all', function ($query) use ($request) {
                        $query->whereHas('facility.customer', function ($query) use ($request) {
                            $query->where('branch_id', $request->branch_id);
                        });
                    })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->whereHas('facility', function ($query) use ($request) {
                                $query->where('facility_code', $request->facility_code);
                            });
                        })
                        ->when($request->filled('nic'), function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('nic', $request->nic);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('created_at', [$startDate, $endDate]);
                        });
                } else {
                    $query = LeasingCRUpdate::with(
                        'facility',
                        'customer.vehicle_detail',
                        'customer.vehicle_detail.valuation_company',
                        'customer.vehicle_detail.supplier',
                        'customer.vehicle_detail.insurance_company',
                        'customer.vehicle_detail.supplier',
                        'customer.vehicle_detail.vehicle_model',
                        'customer.vehicle_detail.vehicle_make',
                        'customer.vehicle_detail.vehicle_type',
                        'customer'
                    );
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-document-cr_book_print-print')) {
                            $buttons .= ' <div class="d-flex">';
                            $buttons .= ' <button class="btn btn-sm m-1 btn-info btnView" id="btnPrint" data-id="' . $data->id . '" title="view"><i class="ri ri-printer-fill"></i></button>';
                            $buttons .= '</div>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('leasings::CR_Print.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function cr_book_print(Request $request)
    {
        $crBook = LeasingCRUpdate::findOrFail($request->id);

        $filePath = $crBook->original_cr;

        $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);

        return view('leasings::CR_Print.print', compact('filePath', 'fileExtension'));
    }
}
