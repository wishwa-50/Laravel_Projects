<?php

namespace Modules\Leasings\app\Http\Controllers;

use Carbon\Carbon;
use setasign\Fpdi\Fpdi;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingPOPrint;

class LeasingPOPrintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $startDate = null;
                $endDate = null;

                if ($request->filled('to')) {
                    $dates = explode(' to ', $request->to);
                    if (count($dates) === 2) {
                        $startDate = Carbon::parse($dates[0])->startOfDay()->format('Y-m-d');
                        $endDate = Carbon::parse($dates[1])->endOfDay()->format('Y-m-d');
                    }
                }
                if ($request->branch_id) {
                    $data = LeasingFacilityDetail::with('customer')
                        ->where('po_print_status', 'pending')
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->fdo != 'all', function ($query) use ($request) {
                            $query->whereHas('fdo', function ($query) use ($request) {
                                $query->where('fdo_status', 'active');
                                $query->where('id', $request->fdo);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })
                        ->when($request->filled('customer_nic'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('nic', $request->nic);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('created_at', [$startDate, $endDate]);
                        });
                } else {
                    $data = [];
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('fdo', function ($data) {
                        $findFdo = $data->fdo;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->fdo_status == "active") {
                                return $fdo->fdo->name ?? "";
                            }
                        }
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_status . '</span>';
                    })
                    ->addColumn('approved_status', function ($data) {
                        return $data->approved_status == "hoo-approve" ? '<span class="badge bg-success">HOO-approve</span>' : '<span class="badge bg-info" style=" text-transform: capitalize;">' . $data->approved_status . '</span>';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-document-po_print-print')) {
                            $buttons .= ' <div class="d-flex">';
                            $buttons .= ' <button class="btn btn-sm m-1 btn-info printPO" id="printPO" data-id="' . $data->id . '" title="print"><i class="ri ri-printer-fill"></i></button>';
                            $buttons .= '</div>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'facility_charges_status', 'facility_status', 'approved_status'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('leasings::po_print.index', compact('branchs'));
        } catch (\Throwable $th) {
            dd($th);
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
    public function store(Request $request): RedirectResponse {}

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
    public function printPO($id)
    {
        try {
            $file_path = resource_path('PDF_Files/Leasings/Purchase_Order.pdf');
            $outputFilePath = resource_path("PDF_Files/Leasings/Purchase_Order_new.pdf");
            $this->fillPO($file_path, $outputFilePath, $id);
            return response()->file($outputFilePath);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => 'Failed to generate PDF',
            ], 500);
        }
    }

    public function fillPO($file, $output_path, $id)
    {
        try {
            DB::beginTransaction();
            $data = LeasingFacilityDetail::with('customer', 'fdo')->where('id', $id)->first();
            $data->po_print_status = 'printed';
            $data->update();

            $fpdi = new FPDI;
            $count = $fpdi->setSourceFile($file);
            for ($i = 1; $i <= $count; $i++) {
                $template = $fpdi->importPage($i);
                $size = $fpdi->getTemplateSize($template);
                $fpdi->AddPage($size['orientation'], array($size['width'], $size['height']));
                $fpdi->useTemplate($template);

                $fpdi->SetFont("helvetica", "B", 9);
                if ($i == 1) {
                    $fpdi->Text(133, 27, Carbon::now()->format('d-m-Y'));
                    $fpdi->Text(133, 32.5, $data->customer->branch->name);
                    $fpdi->Text(70, 32.5, $data->facility_code);
                    $fpdi->Text(62, 63, $data->customer->vehicle_detail->engine_no);
                    $fpdi->Text(112.5, 63, $data->customer->vehicle_detail->chassis_no);
                    $fpdi->Text(49, 68.5, number_format($data->facility_amount, 2, '.', ',') . ' LKR');
                    $fpdi->Text(70, 27, $this->po_code($data->customer->branch_id));
                    $fpdi->SetXY(65, 73);
                    $fpdi->MultiCell(0, 4, wordwrap($data->customer->full_name . ' ' . $data->customer->nic . "\n" . $data->customer->permanent_address, 59, "\n"), 0, 'L');
                }
            }
            $po_print = LeasingPOPrint::Create([
                'facility_id' => $data->id,
                'po_code' =>  $this->po_code($data->customer->branch_id),
                'pdf_path' => $output_path,
                'branch_id' => $data->customer->branch_id,
                'printed_by' => Auth::id(),
                'printed_date' => Carbon::now(),
            ]);

            DB::commit();
            return $fpdi->Output($output_path, 'I');
        } catch (\Throwable $th) {
            DB::rollBack();
        }
    }

    public function po_code($branch_id)
    {

        $lastCode = LeasingPOPrint::where('branch_id', $branch_id)->latest('id')->first();
        $branch_code = Branch::find($branch_id)->code;
        if ($lastCode) {
            $string = $lastCode->po_code;
            $numericPart = substr($string, strrpos($string, '/') + 1);
            $newNumericPart = str_pad(intval($numericPart) + 1, strlen($numericPart), '0', STR_PAD_LEFT);
            $po_code = $branch_code . '/PO' . '/' .  $newNumericPart;
        } else {
            $po_code = $branch_code . '/PO' . '/00001';
        }
        return $po_code;
    }
}
