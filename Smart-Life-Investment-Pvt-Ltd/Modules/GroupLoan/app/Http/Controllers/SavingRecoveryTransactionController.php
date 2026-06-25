<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\GroupLoan\app\Http\Requests\SavingRecoveryTransactionRequest;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanPayment;
use Modules\GroupLoan\app\Models\SavingAccount;
use Modules\GroupLoan\app\Models\SavingAccountTransaction;
use Modules\GroupLoan\app\Models\SavingRecoveryTransaction;
use Modules\GroupLoan\app\Traits\GroupLoanRepaymnetTrait;
use Yajra\DataTables\DataTables;

class SavingRecoveryTransactionController extends Controller
{
    use GroupLoanRepaymnetTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = SavingRecoveryTransaction::with('customer', 'account', 'receipt', 'facility')
                    ->latest();
                if (!\auth()->user()->hasRole('super_admin')) {
                    $data->whereHas('account', function ($query) {
                        $query->where('branch_id', auth()->user()->branch_id);
                    });
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->rawColumns([])
                    ->make(true);
            }
            return view('grouploan::SavingRecovery.index');
        } catch (\Throwable $th) {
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

    /**
     * Store a newly created resource in storage.
     */
    public function store(SavingRecoveryTransactionRequest $request)
    {
        try {
            DB::beginTransaction();
            $ref_no = FinanceGlTransaction::maxReferenceNo()+1;
            $latest_balance = SavingAccount::find($request->account_id);
            $facility = GroupLoanFacilityDetail::where('facility_code', $request->facility_code)->first();
            $recovery = SavingRecoveryTransaction::create([
                'account_id' => $latest_balance->customer_id,
                'customer_id' => $request->account_id,
                'facility_id' => $facility->id,
                'amount_recovered' => $request->debit_amount,
                'recovery_date' => now(),
                'created_by' => auth()->user()->id,
                'ref_no' => $ref_no,
            ]);
            if ($recovery) {
                $current_balance = $latest_balance ? $latest_balance->current_balance : 0;
                $data = SavingAccountTransaction::create([
                    'account_id' => $request->account_id,
                    'date' => now(),
                    'type' => 'DR',
                    'debit' => $request->debit_amount,
                    'description' => 'Installlment Recovery',
                    'amount' =>  $request->debit_amount,
                    'balance' => ($current_balance - $request->debit_amount),
                    'created_by' => auth()->user()->id,
                ]);

                if ($data) {
                    $input = $request->all();
                    $input['facility_id'] = $facility->id;
                    $input['recipt_no'] = $this->getReceiptNumber();
                    $input['created_by'] = auth()->user()->id;
                    $input['created_ip'] = $request->ip();
                    $input['paid_amount'] = $data->amount;
                    $input['payment_type'] = "cash";
                    // $input['transaction_category'] =
                    if ($facility->repayment_type == "weekly") {
                        $input['transaction_category'] = "weekly_installment";
                    } elseif ($facility->repayment_type == "monthly") {
                        $input['transaction_category'] = "monthly_installment";
                    } elseif ($facility->repayment_type == "by_weekly") {
                        $input['transaction_category'] = "by_weekly_installment";
                    } elseif ($facility->repayment_type == "daily") {
                        $input['transaction_category'] = 'daily_installment';
                    }
                    $paymnet = GroupLoanPayment::create($input);
                    $this->group_loan_repayment($paymnet, $facility, $latest_balance);
                    $data = SavingRecoveryTransaction::find($recovery->id);
                    $data->receipt_id = $paymnet->id;
                    $data->update();
                    DB::commit();
                    return response()->json(['message' => 'Installlment Recovery Successfully', 'status' => true], 200);
                } else {
                    DB::rollBack();
                    return response()->json(['message' => 'server error', 'status' => false], 500);
                }
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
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

    public function getSavingAccountsByNic(Request $request)
    {
        try {
            return SavingAccount::with(['customer:id,nic,name_with_initial'])
                ->select('id', 'account_number', 'customer_id')
                ->where('status', 'active')
                ->whereHas('customer', function ($query) use ($request) {
                    $query->where('nic', $request->nic);
                })
                ->get();
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getReceiptNumber()
    {
        $data = GroupLoanPayment::latest('id')->first();
        if ($data != null) {
            $newId = str_pad($data->id + 1, 6, '0', STR_PAD_LEFT);
            $receiptNumber = 'MF/' . $newId;
        } else {
            $receiptNumber = 'MF/000001';
        }
        return $receiptNumber;
    }
}
