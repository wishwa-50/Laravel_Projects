<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\CashierHasUser;
use Modules\Admin\app\Models\CashRegister;
use Modules\Admin\app\Models\LoanChargesType;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Customer\app\Models\Customer;
use Modules\Finance\app\Models\FinanceEntryPostingCategory;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\GroupLoan\app\Http\Requests\GroupLoanFacilityChargesRequest;
use Modules\GroupLoan\app\Models\GroupLoanCenter;
use Modules\GroupLoan\app\Models\GroupLoanCharges;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanProduct;
use Modules\GroupLoan\app\Models\GroupLoanProductGlMapping;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;
use NumberToWords\NumberToWords;
use Yajra\DataTables\DataTables;
use setasign\Fpdi\Fpdi;

class GroupLoanChargesController extends Controller
{
    use FinanceGlTransactionTrait;
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:cashier-micro_loan-facility_charges-create', ['only' => ['create', 'store', 'getReceiptNumber']]);
        $this->middleware('permission:cashier-micro_loan-facility_charges-view|cashier-micro_loan-facility_charges-create', ['only' => ['index', 'show']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $data = GroupLoanFacilityDetail::with('customer', 'approvals', 'charges.charge_name')
                        ->where('facility_charges_status', 'pending')
                        ->whereIn('approved_status', ['pm-approve', 'hoo-approve', 'bm-approve'])
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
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
                        ->when($request->filled('from'), function ($query) use ($request) {
                            $query->whereDate('created_at', '>=', $request->from);
                        })
                        ->when($request->filled('to'), function ($query) use ($request) {
                            $query->whereDate('created_at', '<=', $request->to);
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
                        $findFdo = $data->customer->family_details;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->status == "active") {
                                return $fdo->center->fdo->name ?? "";
                            }
                        }
                    })
                    ->addColumn('facility_charges_status', function ($data) {
                        return $data->facility_charges_status == "paid" ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_charges_status . '</span>';
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_status . '</span>';
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_status . '</span>';
                    })
                    ->addColumn('approved_status', function ($data) {
                        return $data->approved_status == "hoo-approve" ? '<span class="badge bg-success">HOO-approve</span>' : '<span class="badge bg-info" style=" text-transform: capitalize;">' . $data->approved_status . '</span>';
                    })
                    ->addColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('cashier-micro_loan-facility_charges-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView" ';
                            $buttons .= 'data-id="' . $data->id . '" title="view"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('cashier-micro_loan-facility_charges-create')) {
                            $buttons .= '<button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-success btn-sm btn-payment m-1" data-id="' . $data->id . '" data-data=\'' . json_encode($data) . '\'><i class="ri-money-dollar-circle-fill" title="Payment"></i></button>';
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
            $active_banks = BankAccount::pluck('bank')->toArray();;
            $banks = Bank::whereIn('id', $active_banks)->get();
            return view('grouploan::FacilityCharges.index', compact('branchs', 'banks'));
        } catch (\Throwable $th) {
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupLoanFacilityChargesRequest $request)
    {
        DB::beginTransaction();
        try {

            if ($request->paid_amount == $request->charge_amount) {
                $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
                $facility = GroupLoanFacilityDetail::where('facility_code', $request->facility_code)->first();
                $getCharges = PaymentTransactionSummery::where('facility_code', $request->facility_code)->where('status', 'pending')->latest('id')->get();
                $total_paid_amount = 0;
               $cash_register = CashRegister::where('user_id', auth()->user()->id)->where('status', '1')->latest('id')->first();
                foreach ($getCharges as $charge) {
                    $groupLoanCharges = GroupLoanCharges::create([
                        'facility_code' => $charge->facility_code,
                        'facility_id' => $facility->id,
                        'charges_type' => $charge->transaction_category,
                        'charge_amount' => $charge->amount,
                        'payment_amount' => $charge->amount,
                        'balance_amount' => 0,
                        'payment_type' => $request->payment_type,
                        'cheque_no' => $request->cheque_no,
                        'cheque_date' => $request->cheque_date,
                        'reference_no' => $request->reference_no,
                        'status' => 'paid',
                        'remark' => $request->remark,
                        'status_by' => auth()->user()->id,
                        'created_by' => auth()->user()->id,
                        'receipt_no' => $this->getReceiptNumber(),
                        'account_id' => $request->account_id,
                        'bank_id' => $request->bank_id,
                        'cash_register_id' => $cash_register ? $cash_register->id : null,
                    ]);
                    $data = PaymentTransactionSummery::create([
                        'facility_code' => $charge->facility_code,
                        'facility_id' => $facility->id,
                        'amount' => $charge->amount,
                        'credit' => $charge->amount,
                        'transaction_category' => $charge->transaction_category,
                        'date' => now(),
                        'balance' => $charge->balance - $charge->amount,
                        'status' => 'confirm',
                        'remark' => $request->remark,
                        'created_ip' => $request->ip(),
                        'created_by' => auth()->user()->id,
                        'receipt_no' => $groupLoanCharges->receipt_no,
                        'payment_type' => $request->payment_type,
                        'cheque_no' => $request->cheque_no,
                        'ref_no' => $ref_no,
                    ]);

                    $total_paid_amount += $data->amount;
                    $charge->update([
                        'status' => 'confirm',
                    ]);
                    /* ** gl transaction ** */
                    $dr_gl_id = null;
                    $debit_entry = null;
                    if ($request->payment_type == 'transfer') {
                        $dr_gl_id = $groupLoanCharges->account->gl_id;
                    } else {
                        // $debit_entry = 'Installment Payment to Cashier (Curr Asset)';
                        $cash_register = CashRegister::where('user_id', auth()->user()->id)->where('status', '1')->latest('id')->first();
                        $dr_gl_id = $cash_register->cashier->gl_id;
                    }
                    $credit_entry = '';
                    $description = '';
                    $category = '';
                    if (str_contains($data->transaction_category, 'document')) {
                        $credit_entry = 'Document Fee';
                        $description = 'document charges for ' . $data->facility_code;
                        $category = 'MDF';
                    } elseif (str_contains($data->transaction_category, 'service')) {
                        $credit_entry = 'Service Charge';
                        $description = 'service charge for ' . $data->facility_code;
                        $category = 'MSC';
                    } else {
                        $credit_entry = 'Other Charges';
                        $description = 'other charges for ' . $data->facility_code;
                        $category = 'MOC';
                    }
                    $model = 'Modules\GroupLoan\app\Models\GroupLoanProductGlMapping';
                    $amount = $data->amount;
                    $dr_branch = Auth::user()->branch_id;
                    $cr_branch = $facility->customer->branch_id;
                    $cheque_no = $request->cheque_no ?? null;
                    $date = $data->date;
                    $created_by = $data->created_by;
                    $gl_transaction = $this->loanGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by, $dr_gl_id);
                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }
                    /* Inter Bank Transaction */
                    $from_branch = Auth::user()->branch_id;
                    $to_branch = $facility->customer->branch_id;
                    $description = $description . ' (IBT)';
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = 'CR';
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, $category . 'IT', $amount, 1);
                        if (!$interBranchGlTransaction['success']) {
                            return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        }
                    }
                    /* ********************** */
                }
                $facility->update(['facility_charges_status' => 'paid']);
                DB::commit();
                return response()->json(['message' => 'Facility Charges Paid Successfully', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => "Only paid the total charge amount..!", 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('grouploan::create');
    }

    public function getReceiptNumber()
    {
        $data = GroupLoanCharges::latest('id')->first();
        if ($data != null) {
            $newId = str_pad($data->id + 1, 7, '0', STR_PAD_LEFT);
            $receiptNumber = 'MF/CH/' . $newId;
        } else {
            $receiptNumber = 'MF/CH/0000001';
        }
        return $receiptNumber;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $charges = GroupLoanCharges::with('charges')->findOrFail($id);
            $charges->status = 'reject';
            $charges->status_by = auth()->user()->id;
            $charges->status_ip = $request->ip();
            $charges->update();

            $paySummery = PaymentTransactionSummery::where([
                ['facility_code', $request->loan_code],
                ['transaction_category', $request->charges->loan_charge]
            ])->get();
            $paySummery->status = 'reject';
            $paySummery->status = 'reject';
            $paySummery->status_by = auth()->user()->id;
            $paySummery->status_ip = $request->ip();
            $paySummery->update();

            DB::commit();
            return response()->json(['message' => 'Saved Successfully', 'status' => true], 200);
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
        return view('grouploan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('grouploan::edit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function getChargesByLoanCode($code)
    {
        $data['charges_types'] = LoanChargesType::all();
        $data['facility_details'] = GroupLoanFacilityDetail::with(
            'customer',
            'products',
            'products.periods',
            'products.periods.period',
            'charges'
        )->where('facility_code', $code)->get();
        return $data;
    }

    public function getFacilityCharges($id)
    {
        try {
            //code...
            $data = GroupLoanFacilityDetail::with('customer', 'approvals', 'charges.charge_name')->findOrFail($id);
            return response()->json($data, 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getBankAccountsByBank($id)
    {
        return BankAccount::where('bank', $id)->get();
    }

    public function group_loan_charges_receipts(Request $request)
    {
         try {
            ini_set('memory_limit', '4096M');

            if ($request->ajax()) {
                // dd('here');
                if (Auth::user()->hasRole('super_admin')) {
                    $data = GroupLoanFacilityDetail::with('customer', 'approvals', 'payments', 'facility_cancel');
                } else {
                    $branch_customer_ids = Customer::where('branch_id', \auth()->user()->branch_id)->pluck('id')->toArray();
                    $data = GroupLoanFacilityDetail::with('customer', 'approvals', 'payments', 'facility_cancel')->whereIn('customer_id', $branch_customer_ids);
                }
                $data = $data->when(
                    $request->facility_status != 'all',
                    function ($query) use ($request) {
                        $query->whereIn('facility_status', [$request->facility_status]);
                    }
                );
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('fdo', function ($data) {
                        $findFdo = $data->customer->family_details;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->status == "active") {
                                return $fdo->center->fdo->name ?? "";
                            }
                        }
                    })
                    ->addColumn('facility_charges_status', function ($data) {
                        return $data->facility_charges_status == "paid" ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_charges_status . '</span>';
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_status . '</span>';
                    })
                    ->addColumn('facility_status', function ($data) {
                        $statusColors = [
                            'pending' => 'bg-warning',
                            'canceled' => 'bg-danger',
                            'pending-cancel' => 'bg-warning',
                            'reject-cancel' => 'bg-dark',
                            'activated' => 'bg-success',
                            'matured' => 'bg-info',
                            'settled' => 'bg-secondary',
                            'write-of' => 'bg-danger',
                            'rejected' => 'bg-danger',
                        ];

                        $status = strtolower($data->facility_status);
                        $colorClass = $statusColors[$status] ?? 'bg-light text-dark';

                        return '<span class="badge ' . $colorClass . '" style="text-transform: capitalize;">' . ucfirst(str_replace('-', ' ', $status)) . '</span>';
                    })

                    ->addColumn('approved_status', function ($data) {
                        return $data->approved_status == "hoo-approve" ? '<span class="badge bg-success">HOO-approve</span>' : '<span class="badge bg-info" style=" text-transform: capitalize;">' . $data->approved_status . '</span>';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        // if (auth()->user()->can('micro_loan-application-facility-view')) {
                        //     $buttons .= ' <div class="d-flex">';
                        //     $buttons .= ' <button class="btn btn-sm m-1 btn-info btnView" id="btnView" data-id="' . $data->id . '" title="view"><i class="ri ri-file-list-fill"></i></button>';
                        //     $buttons .= ' <button class="btn btn-warning btn-sm btn-schedule my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri-window-fill" title="Schedule"></i></button>';
                        //     $buttons .= '</div>';
                        // }
                        // if (auth()->user()->can('micro_loan-approval-loan_cancellation-module')) {
                        //     if (empty($data->payments->count() > 0)) {
                        //         if (empty($data->facility_cancel->count() > 0)) {
                        //             $buttons .= '<button class="btn btn-sm m-1 btn-danger btnCancel" id="btnCancel" ';
                        //             $buttons .= 'data-id="' . $data->id . '" title="Cancel"><i class="ri-close-circle-line"></i></button>';
                        //         }
                        //     }
                        // }
                        // if (auth()->user()->can('micro_loan-document-agreement-print')) {
                            // if ($data->agreement_status == 'pending') {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnPrint" id="btnPrint" title="Print"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri  ri-printer-fill"></i></button>';
                            // }
                        // }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'facility_charges_status', 'facility_status', 'approved_status'])
                    ->make(true);
            }
            $products = GroupLoanProduct::all();
            $periods = LoanPeriods::all();
            $cros = User::all();
            $charges = LoanChargesType::all();
            $banks = Bank::all();
            return view('grouploan::FacilityCharges.printReceipts', compact('periods', 'charges', 'cros', 'products', 'banks'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function printPromissoryNote($id)
    {
        try {
            $outputDirectory = resource_path("PDF_Files/GroupLoan/Agreement/");
            $filePath = "{$outputDirectory}Charges_voucher.pdf";
            $outputPath = "{$outputDirectory}Charges_voucher.pdf";
            $this->fillPromissoryNote($filePath, $outputPath, $id);
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function fillPromissoryNote($file, $output_path, $id)
    {
        try {
            $data = GroupLoanFacilityDetail::with('customer','charges') // eager load charges
                ->where('id', $id) // your facility ID
                ->first();

            // dd($data->customer);
            // $center = GroupLoanCenter::with('has_fdo')->get();
            // dd($center);

            $data->customer_info = $data
                ? $data->customer->code . ' | ' . $data->customer->name_with_initial
                : '';

            $data->issue_date = Carbon::now()->format('Y-m-d');

            $fpdi = new FPDI;
            $count = $fpdi->setSourceFile($file);
            $fpdi->SetTitle('Charges Receipt - (' . $data->facility_code . ')');
            for ($i = 1; $i <= $count; $i++) {
                $template = $fpdi->importPage($i);
                $size = $fpdi->getTemplateSize($template);
                $fpdi->AddPage($size['orientation'], array($size['width'], $size['height']));
                $fpdi->useTemplate($template);


                if ($i == 1) {
                    $fpdi->SetFont("times", "B", 11);
                    $fpdi->Text(32, 46, $data->customer->branch->address? : $data->customer->branch->name);
                    $fpdi->Text(40, 52.5, $data->customer->branch->contact_no);
                    $fpdi->SetFont("Arial", "", 10);
                    $fpdi->Text(70, 81, $data->issue_date);
                    // $fpdi->Text(70, 87, $data->receipt_no? : 'no receipt number');
                    // $fpdi->SetFont("helvetica", "b", 9);
                    $fpdi->Text(70, 87, $data->facility_code);
                    $fpdi->Text(70, 94, $data->grunting_date);

                    $fpdi->Text(70, 100, $data->customer->code);
                    $fpdi->Text(70, 107, $data->customer->full_name);

                    $fpdi->Text(70, 113.5, $data->customer->nic);
                    $fpdi->Text(70, 120, $data->customer->mobile_no);

                    // $fpdi->Text(70, 93, $data->customer_info);


                    $y = 149.5;
                    $total_charge_amount = 0;
                    $facilitycharges = GroupLoanCharges::where('facility_code', $data->facility_code)->get();

                    foreach ($facilitycharges as $charge) {
                        // dd($charge);
                        $receiptNo = $charge->receipt_no ?? 'No receipt';
                        $fpdi->Text(39.5, $y, $receiptNo);
                        $description = $charge->charges_type ?? 'No description';
                        $fpdi->Text(85, $y, $description);
                        // $charge_amount = $charge->charge_amount ?? 'No amount found';
                        $charge_amount = number_format($charge->charge_amount, 2, '.', '');
                        $fpdi->Text(155, $y, $charge_amount);

                        // $totalChargeAmount += $charge_amount;
                        $total_charge_amount += (float)$charge->charge_amount;

                        $y += 7;
                    }

                    $total_charge_amount = number_format($total_charge_amount, 2, '.', '');
                    $fpdi->SetFont("times", "B", 11);
                    $fpdi->Text(135, 180.5, 'Total :');
                    $fpdi->SetFont("Arial", "", 10);
                    $fpdi->Text(155, 180.5, $total_charge_amount);

                    $fpdi->Text(95, 219.5, $data->center->fdo->name);
                    $fpdi->Text(95, 234, $data->customer->branch->manager->name);
                    $fpdi->Text(95, 248.5, $data->customer->name_with_initial);

                }
            }
            $filename = 'Charges Receipt - (' . $data->facility_code . ').pdf';

            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            ob_clean();
            flush();

            return $fpdi->Output($filename, 'I');
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function amountToWords($amount ,$type = 'rupees')
    {
        $numberToWords = new NumberToWords();
        $numberTransformer = $numberToWords->getNumberTransformer('en');

        $amount = number_format((float) $amount, 2, '.', '');
        [$rupees, $cents] = explode('.', $amount);

        $rupeesWords = $numberTransformer->toWords((int)$rupees);
        $centsWords = $numberTransformer->toWords((int)$cents);

        $result = ucfirst($rupeesWords) .' '.$type;

        if ((int)$cents > 0) {
            $result .= ' and ' . $centsWords . ' Cents';
        }

        return ucwords($result);
    }
}
