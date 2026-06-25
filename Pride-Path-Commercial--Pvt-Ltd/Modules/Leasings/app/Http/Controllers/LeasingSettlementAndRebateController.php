<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\app\Http\Requests\SettlementAndRebateApprovalRequest;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingPaidCapitalInterest;
use Modules\Leasings\app\Models\LeasingPayment;
use Modules\Leasings\app\Models\LeasingPaymentTransactionSummery;
use Modules\Leasings\app\Models\LeasingSettlementAndRebate;
use Validator;
use Yajra\DataTables\Facades\DataTables;

class LeasingSettlementAndRebateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = LeasingSettlementAndRebate::with('facility.customer', 'request_user');
                return DataTables::of($data)
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('micro_loan-operation-settlement_and_rebate-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        //  if (auth()->user()->can('micro_loan-application-customer_family_detail-update')) {
                        // $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#approveModel" class="btn btn-success btn-sm btn-approve my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-task-line"></i></button> ';
                        //  }
                        // if (auth()->user()->can('delete-user')) {
                        // if($data->status==1)
                        // $buttons .= '<button class="btn btn-danger btn-sm btn-delete my-1" onclick="handleBlacklist(\''. route('customer.blacklist', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })">Blacklist</button>';
                        // }
                        return $buttons;
                    })
                    ->addColumn('status', function ($data) {
                        $statusLabels = [
                            'pending' => 'warning',
                            'approved' => 'success',
                            'rejected' => 'danger'
                        ];
                        $statusText = ucfirst($data->status);
                        $statusClass = $statusLabels[$data->status] ?? 'secondary';
                        return "<span class=\"badge bg-$statusClass\">$statusText</span>";
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
            //throw $th;
        }
        return view('leasings::Settlement_and_Rebate.index');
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
            $validator = Validator::make($request->all(), [
                'rebate' => ['required', 'numeric', 'min:0'],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation Failed',
                    'errors' => $validator->errors(),
                ], 422);
            }
            $input = $request->all();
            // dd($input);
            $facility = LeasingFacilityDetail::where('facility_code', $request->facility_code)->first();
            $input['facility_id'] = $facility->id;
            $input['requested_user_id'] = auth()->user()->id;
            $input['created_by'] = auth()->user()->id;
            $input['request_ip'] = $request->ip();
            // $data = $this->installment($request->final_facility_amount, $request->interest_rate, $request->period, $request->down_payment);

            $data = LeasingSettlementAndRebate::create($input);
            if ($data) {
                return response()->json([
                    'message' => 'Rebate Request Created Successfully',
                    'status' => true
                ], 200);
            } else {
                return response()->json(['message' => 'Rebate Request Created Failed'], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Rebate Request Created Failed ' . $th->getMessage()], 500);
        }
    }

    public function rebate_approval(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingSettlementAndRebate::with('facility.customer', 'request_user');
                } else {
                    $branch_customer_ids = Customer::where('branch_id', auth()->user()->branch_id)->pluck('id')->toArray();
                    $branch_facility_ids = LeasingFacilityDetail::whereIn('customer_id', $branch_customer_ids)->pluck('id')->toArray();
                    $data = LeasingSettlementAndRebate::with('facility.customer', 'request_user')->whereIn('facility_id', $branch_facility_ids);
                }
                return DataTables::of($data)
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        if ($data->status == 'pending') {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#approveModel" class="btn btn-success btn-sm btn-approve my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-task-line"></i></button> ';
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#approveModel" class="btn btn-danger btn-sm btn-reject my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-close-line"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->addColumn('status', function ($data) {
                        $statusLabels = [
                            'pending' => 'warning',
                            'approved' => 'success',
                            'rejected' => 'danger'
                        ];
                        $statusText = ucfirst($data->status);
                        $statusClass = $statusLabels[$data->status] ?? 'secondary';
                        return "<span class=\"badge bg-$statusClass\">$statusText</span>";
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
            //throw $th;
        }
        return view('leasings::Settlement_and_Rebate.approval');
    }

    public function rebate_rejected(SettlementAndRebateApprovalRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = LeasingSettlementAndRebate::with('facility')->find($request->data_id);
            if ($data) {
                $input = $request->all();

                $input['approved_user_id'] = auth()->user()->id;
                $input['approved_ip'] = $request->ip();
                $input['status'] = 'rejected';
                $data->update($input);
                // dd($data);
                DB::commit();
                return response()->json(['message' => 'Settlement & Rebate Rejected ', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error ', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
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

    public function get_by_facility_code(Request $request)
    {
        try {
            $facility = LeasingFacilityDetail::with('customer', 'products.periods.period_data')->where('facility_code', $request->code)->first();
            $facility['total_paid_amount'] = $facility->total_payments;
            $facility['total_paid_capital'] = $facility->paid_capital;
            $facility['total_paid_interest'] = $facility->paid_interest;
            $facility['total_paid_default'] = $facility->total_paid_default;
            $facility['total_due_interest'] = $facility->total_due_interest;
            if ($facility) {
                return response()->json(['data' => $facility], 200);
            } else {
                return response()->json(['data' => []], 200);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getReceiptNumber()
    {
        $data = LeasingPayment::latest('id')->first();
        if ($data != null) {
            $newId = str_pad($data->id + 1, 6, '0', STR_PAD_LEFT);
            $receiptNumber = 'MF/RE/' . $newId;
        } else {
            $receiptNumber = 'MF/RE/000001';
        }
        return $receiptNumber;
    }

    public function rebate_approved(SettlementAndRebateApprovalRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = LeasingSettlementAndRebate::with('facility')->find($request->data_id);
            if ($data) {
                $input = $request->all();
                $input['approved_user_id'] = auth()->user()->id;
                $input['approved_ip'] = $request->ip();
                $input['status'] = 'approved';
                $data->update($input);

                $payments = LeasingPayment::create([
                    'facility_id' => $data->facility_id,
                    'paid_amount' => $data->deduction_amount,
                    'transaction_category' => 'rebate',
                    'remark' => $data->approved_remark,
                    'status' => 'confirm',
                    'payment_type' => 'cash',
                    'receipt_no' => $this->getReceiptNumber(),
                    'created_by' => auth()->user()->id,
                ]);

                if ($payments) {
                    $get_latest = LeasingPaymentTransactionSummery::where('facility_id', $data->facility->id)->latest('id')->first();
                    $transaction = LeasingPaymentTransactionSummery::create([
                        'facility_code' => $data->facility->facility_code,
                        'facility_id' => $data->facility->id,
                        'amount' => $data->deduction_amount,
                        'credit' => $data->deduction_amount,
                        'receipt_no' => $payments->recipt_no,
                        'transaction_category' => 'rebate',
                        'balance' => $get_latest->balance - $data->deduction_amount,
                        'created_by' => auth()->user()->id,
                        'remark' => $data->approved_remark,
                        'date' => now(),
                        'payment_type' => 'cash',
                        'interest' => $data->deduction_amount,
                    ]);

                    if ($transaction) {
                        LeasingPaidCapitalInterest::create([
                            'facility_id' => $data->facility->id,
                            'paid_interest' => $data->deduction_amount,
                            'receipt_no' => $payments->recipt_no,
                            'created_by' => auth()->user()->id,
                        ]);
                        $facility = LeasingFacilityDetail::find($data->facility->id);
                        $facility->current_balance = $facility->current_balance - $data->deduction_amount;
                        $facility->interest_balance = $facility->interest_balance - $data->deduction_amount;
                        $facility->update();
                    }
                    DB::commit();
                    return response()->json(['message' => 'Settlement & Rebate Approval success', 'status' => true], 200);
                } else {
                    return response()->json(['message' => 'server error ', 'status' => false], 500);
                }
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }
}
