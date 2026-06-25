<?php

namespace Modules\PersonalLoan\app\Http\Controllers;

use App\Exports\PersonalLoan\PersonalLoanDataSheetExport;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\PersonalLoan\app\Models\PersonalLoanDataSheet;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityDetails;
use Yajra\DataTables\DataTables;

class PersonalLoanDataSheetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = PersonalLoanFacilityDetails::with(
                    'customer',
                    'bank_details',
                    'bank_details.bank',
                    'bank_details.branch'
                )
                    ->whereIn('approved_status', ['pm-approve', 'hoo-approve'])
                    ->whereIn('facility_status', ['pending'])
                    ->whereIn('data_sheet_status', ['pending'])
                    ->whereIn('facility_charges_status', ['paid']);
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
                        if (auth()->user()->can('micro_loan-finance-data_sheet-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView" ';
                            $buttons .= 'data-id="' . $data->id . '" title="view"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['check_box', 'account_name', 'facility_amount', 'action', 'data_sheet_status'])
                    ->make(true);
            }
            $banks = Bank::all();
            return view('personalloan::DataSheet.index', ['banks' => $banks]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_pl_bank_details(Request $request)
    {
        $bankDetails = BankAccount::with('bankBranch', 'visible_product.main_products')->where('bank', $request->id)
            ->whereHas('visible_product.main_products', function ($q) {
                $q->whereIn('main_product', ['PL', 'PL', 'pl']);
            })->get();
        return $bankDetails;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('personalloan::create');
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
            $array_ids = [];
            if ($request->selectedValues) {
                foreach ($request->selectedValues as $val) {
                    $array_ids[] = $val;
                }
            }
            if (!is_null($facilityId) && is_array($facilityId) && count($facilityId) > 0) {
                $badge_no = $this->badgeNo();
                foreach ($facilityId as $facility) {
                    $dataSheet = new PersonalLoanDataSheet();
                    $dataSheet->facility_id = $facility;
                    $dataSheet->bank_id = $request->bank_id;
                    $dataSheet->detail_id = $request->detail_id;
                    $dataSheet->badge_no = $badge_no;
                    $dataSheet->created_by = auth()->user()->id;
                    $dataSheet->save();
                }
                PersonalLoanFacilityDetails::whereIn('id', $facilityId)->update(['data_sheet_status' => 'issued']);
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
        $dataBadge = PersonalLoanDataSheet::max('badge_no');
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
        $fileName = 'personal_loan_data_sheet_' . now()->format('Ymd_His') . '.xlsx';
        $filePath = $folderPath . '/' . $fileName;
        Excel::store(new PersonalLoanDataSheetExport($array_ids), $filePath, 'public');
        $url = asset('storage/' . $filePath);
        return $url;
    }


    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('personalloan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('personalloan::edit');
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
