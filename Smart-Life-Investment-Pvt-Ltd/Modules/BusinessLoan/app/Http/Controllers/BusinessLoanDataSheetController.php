<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use App\Exports\BusinessLoan\BusinessLoanDataSheetExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\BusinessLoan\app\Models\BusinessLoanDataSheet;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\Customer\app\Models\Customer;
use Yajra\DataTables\DataTables;

class BusinessLoanDataSheetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:business_loan-finance-data_sheet-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:business_loan-finance-data_sheet-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:business_loan-finance-data_sheet-update', ['only' => ['edit', 'update']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = BusinessLoanFacilityDetails::with(
                        'customer',
                        'bank_details',
                        'bank_details.bank',
                        'bank_details.branch'
                    )
                        ->whereIn('approved_status', ['pm-approve', 'hoo-approve'])
                        ->whereIn('facility_status', ['pending'])
                        ->whereIn('data_sheet_status', ['pending'])
                        ->whereIn('facility_charges_status', ['paid']);
                } else {
                    $branch_customer_ids = Customer::where('branch_id', auth()->user()->branch_id)->pluck('branch_id')->toArray();
                    $data = BusinessLoanFacilityDetails::with(
                        'customer',
                        'bank_details',
                        'bank_details.bank',
                        'bank_details.branch'
                    )
                        ->whereHas('customer', function ($data) use ($branch_customer_ids) {
                            $data->whereIn('branch_id', $branch_customer_ids);
                        })
                        ->whereIn('approved_status', ['pm-approve', 'hoo-approve'])
                        ->whereIn('facility_status', ['pending'])
                        ->whereIn('data_sheet_status', ['pending'])
                        ->whereIn('facility_charges_status', ['paid']);
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('check_box', function ($data) {
                        $checkBox = '';
                        $checkBox .= '<div class="form-check">';
                        $checkBox .= '<input class="form-check-input fs-15 checkAll" ';
                        $checkBox .= 'type="checkbox" " value="' . $data->id . '" name="selectedLoans[]">';
                        $checkBox .= '</div>';
                        return $checkBox;
                    })
                    ->addColumn('account_name', function ($data) {
                        $cusName = str_replace(' ', '', $data->customer->name_with_initial);
                        return $cusName;
                    })
                    ->addColumn('data_sheet_status', function ($data) {
                        return $data->data_sheet_status == "issued" ? '<span class="badge bg-success">Issued</span>' : '<span class="badge bg-warning">' . $data->data_sheet_status . '</span>';
                    })
                    ->addColumn('created_at', function ($data) {
                        return $data->created_at;
                    })
                    ->addColumn('fdo', function ($data) {
                        $findFdo = $data->customer->family_details;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->status == "active") {
                                return $fdo->center->fdo->name ?? "";
                            }
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('business_loan-application-business_loan_guarantor-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView" ';
                            $buttons .= 'data-id="' . $data->id . '" title="view"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['check_box', 'account_name', 'facility_amount', 'action', 'data_sheet_status'])
                    ->make(true);
            }
            $banks = Bank::all();
            return view('businessloan::DataSheet.index', ['banks' => $banks]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function get_bl_bank_details(Request $request)
    {
        $bankDetails = BankAccount::with('bankBranch', 'visible_product.main_products')->where('bank', $request->id)
            ->whereHas('visible_product.main_products', function ($q) {
                $q->whereIn('main_product', ['BL', 'Business', 'Bl', 'bl','micro','Micro']);
            })->get();
        return $bankDetails;
    }
    /**cd 
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('businessloan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            if (!isset($request->bank_id)) {
                return response()->json(['message' => 'Please Choose Bank And Account For Create Datasheet', 'status' => false], 500);
            }
            if (!isset($request->detail_id)) {
                return response()->json(['message' => 'Please Choose Bank Account For Create Datasheet', 'status' => false], 500);
            }
            DB::beginTransaction();
            $facilityId = $request->selectedValues;


            if (empty($facilityId)) {
                return response()->json(['message' => 'Please Choose Facility Details', 'status' => false], 500);
            }

            $array_ids = [];
            if ($request->selectedValues) {
                foreach ($request->selectedValues as $val) {
                    $array_ids[] = $val;
                }
            }
            if (!is_null($facilityId) && is_array($facilityId) && count($facilityId) > 0) {
                $badge_no = $this->badgeNo();
                foreach ($facilityId as $facility) {
                    $dataSheet = new BusinessLoanDataSheet();
                    $dataSheet->facility_id = $facility;
                    $dataSheet->bank_id = $request->bank_id;
                    $dataSheet->detail_id = $request->detail_id;
                    $dataSheet->badge_no = $badge_no;
                    $dataSheet->created_by = auth()->user()->id;
                    $dataSheet->save();
                }
                BusinessLoanFacilityDetails::whereIn('id', $facilityId)->update(['data_sheet_status' => 'issued']);
            }
            DB::commit();
            $excelFilePath = $this->generateExcel($array_ids);
            $response = [
                'message' => 'DataSheet Created Successfully',
                'status' => true,
                'excel_url' => $excelFilePath,
            ];

            return response()->json($response, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function badgeNo()
    {
        $dataBadge = BusinessLoanDataSheet::max('badge_no');
        if (!is_null($dataBadge)) {
            $dataBadge += 1;
        } else {
            $dataBadge = 1;
        }
        return $dataBadge;
    }
    public function generateExcel($array_ids)
    {
        $folderPath = 'datasheet';
        if (!Storage::disk('public')->exists($folderPath)) {
            Storage::disk('public')->makeDirectory($folderPath);
            $directory_path = Storage::disk('public')->path($folderPath);
            chmod($directory_path, 0777);
        }
        $fileName = 'business_loan_data_sheet_' . now()->format('Ymd_His') . '.xlsx';
        $filePath = $folderPath . '/' . $fileName;

        // Delete the existing file if it exists to avoid overwriting
        if (Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }

        Excel::store(new BusinessLoanDataSheetExport($array_ids), $filePath, 'public');
        $url = asset('storage/' . $filePath);
        return $url;
    }




    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('businessloan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('businessloan::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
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
}
