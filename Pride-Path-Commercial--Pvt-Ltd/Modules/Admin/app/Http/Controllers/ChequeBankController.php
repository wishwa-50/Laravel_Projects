<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\ChequeBankRequest;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\CashierHasUser;
use Modules\Admin\app\Models\CashRegister;
use Modules\Admin\app\Models\ChequeBank;
use Modules\Admin\app\Models\ChequeBankHasCheque;
use Modules\Admin\app\Models\PaymentCollectionCheque;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Yajra\DataTables\Facades\DataTables;

class ChequeBankController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $startDate = Carbon::parse($request->date)->startOfDay();
                $endDate = Carbon::parse($request->date)->endOfDay();
                $cash_register = CashRegister::where('user_id',auth()->user()->id)->where('status', 1)->latest('id')->first();
                $data = PaymentCollectionCheque::with('bank', 'branch')->where('status', 0)
                    ->latest()
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->where('cashier_id',$cash_register->cashier_id);
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('date', function ($data) {
                        return $data->banked_time;
                    })
                    ->addColumn('facility_code', function ($data) {
                        $modelClass = $data->model_type;
                        if (!class_exists($modelClass)) {
                            return 'Model class not found: ' . $modelClass;
                        }
                        $payment = $modelClass::with('facility')->find($data->payment_id);
                        return $payment ? $payment->facility->facility_code : 'N/A';
                    })
                    ->addColumn('receipt_no', function ($data) {
                        $modelClass = $data->model_type;
                        if (!class_exists($modelClass)) {
                            return 'Model class not found: ' . $modelClass;
                        }
                        $payment = $modelClass::find($data->payment_id);
                        return $payment ? $payment->recipt_no : 'N/A';
                    })
                    ->addColumn('module', function ($data) {
                        $modelClass = $data->model_type;
                        switch ($modelClass) {
                            case 'Modules\GroupLoan\app\Models\GroupLoanPayment':
                                return 'Micro';

                            case 'Modules\BusinessLoan\app\Models\BusinessLoanPayment':
                                return 'BL';

                            case 'Modules\Leasings\app\Models\LeasingPayment':
                                return 'HP';

                            case 'Modules\PersonalLoan\app\Models\PersonalLoanPayment':
                                return 'PL';

                            default:
                                return 'Unknown Module';
                        }
                    })
                    ->addColumn('check_box', function ($data) {
                        $checkBox = '';
                        $checkBox .= '<div class="form-check">';
                        $checkBox .= '<input class="form-check-input fs-15 checkAll" name="selected_cheque[]" id="check_box_' . $data->id . '"';
                        $checkBox .= ' type="checkbox" value="' . $data->id . '" >';
                        $checkBox .= '<input type="hidden" name="cheque_amount[]" id="cheque_amount' . $data->id . '" data-id="' . $data->id . '"  value="' . $data->amount . '">';
                        $checkBox .= '</div>';
                        return $checkBox;
                    })

                    ->rawColumns(['action', 'facility_code', 'receipt_no', 'module', 'check_box'])
                    ->make(true);
            }
            $banks = Bank::all();
            $cash_register = CashRegister::where('user_id',auth()->user()->id)->where('status', 1)->latest('id')->first();
            $todayTotal = (new PaymentCollectionCheque())->getTodayChequeTotal($cash_register->cashier_id);
            return view('admin::Cashier.cheque_bank', ['banks' => $banks, 'todayTotal' => $todayTotal]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ChequeBankRequest $request)
    {
        try {
            DB::beginTransaction();
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            if ($request->cheque_bank <= 0) {
                return response()->json(['message' => "Plese select a cheque", 'status' => false], 500);
            }
           $cash_register = CashRegister::where('user_id', auth()->user()->id)->where('status', '1')->latest('id')->first();
            if (!$cash_register) {
                return response()->json(['message' => "You must Cash Register first", 'status' => false], 500);
            }
            $data = [
                'branch_id' => auth()->user()->branch_id,
                'cashier_id' => auth()->user()->id,
                'cheque_in_hand' => $request->cheque_in_hand,
                'cheque_bank' => $request->cheque_bank,
                'banked_time' => $request->banked_time,
                'ref_no' => $ref_no,
                'cash_register_id' => $cash_register?$cash_register->id : null,
            ];
            ChequeBank::create($data);
            foreach ($request['selected_cheque'] as $index => $chequeId) {
                $chequeDataSet = PaymentCollectionCheque::find($chequeId);
                $chequeData = [
                    'cheque_no' => $chequeDataSet->cheque_no,
                    'cheque_date' => $chequeDataSet->cheque_date,
                    'amount' => $chequeDataSet->amount,
                ];
                ChequeBankHasCheque::create($chequeData);
                $chequeDataSet->status =1;
                $chequeDataSet->save();
            }
            /** GL Transaction */
            $dr_gl_id = $cash_register->cashier->gl_id;
            $bankAccount = BankAccount::findOrFail($request->bank_account_id);
            $cr_gl_id = $bankAccount->gl_id;
            $glArray = [
                [
                    'gl_account_id' => $cr_gl_id,
                    'branch_id' => $bankAccount->branch_id,
                    'transaction_type' => 'DR',
                    'amount' => $request->cheque_bank,
                ],
                [
                    'gl_account_id' => $dr_gl_id,
                    'branch_id' => Auth::user()->branch_id,
                    'transaction_type' => 'CR',
                    'amount' => $request->cheque_bank,
                ],
            ];

            foreach ($glArray as $gl) {
                $gl_transaction = $this->storeGlTransaction(
                    $gl['gl_account_id'],
                    $gl['branch_id'],
                    $ref_no,
                    "Cheque Bank",
                    $gl['transaction_type'],
                    'CHB',
                    $gl['amount'],
                    ''
                );

                if (!$gl_transaction['success']) {
                    DB::rollBack();
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }
            }
            /* Inter Bank Transaction */
            $from_branch = $bankAccount->branch_id;
            $to_branch = auth()->user()->branch_id;
            $description = "Cheque Bank";
            if ($from_branch != $to_branch) {
                $from_branch_transaction_type = 'CR';
                $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'CHBIT', $request->cheque_bank);

                if (!$interBranchGlTransaction['success']) {
                    DB::rollBack();
                    return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                }
            }
            /* ********************** */
            $gl_transaction = $this->approveOrRejectGlTransaction($ref_no, 1);
            if (!$gl_transaction['success']) {
                DB::rollBack();
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }
            /** End GL Transaction */
            DB::commit();
            return response()->json(['message' => "Cheques Banked success..!", 'status' => true], 200);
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
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('admin::edit');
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
}
