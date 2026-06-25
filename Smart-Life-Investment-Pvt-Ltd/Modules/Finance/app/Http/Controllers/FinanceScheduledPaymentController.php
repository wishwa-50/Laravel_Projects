<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Http\Requests\ScheduledPaymentRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceScheduledPayment;
use Modules\Finance\app\Models\FinanceScheduledPaymentDetail;
use Modules\Finance\app\Models\FinanceSupplier;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Yajra\DataTables\DataTables;

class FinanceScheduledPaymentController extends Controller
{
    use FinanceGlTransactionTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-scheduled_payment-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-scheduled_payment-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-scheduled_payment-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-scheduled_payment-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-scheduled_payment-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-scheduled_payment-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceScheduledPayment::with('details', 'details.debit_gl', 'from_branch');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function ($data) {
                        return $data->from_branch->name ?? '';
                    })
                    ->addColumn('approved_by', function ($data) {
                        if ($data->approve_status === 1) {
                            return $data->approved_user->name ?? '';
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_user->name ?? '';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('approved_date', function ($data) {
                        if ($data->approve_status === 1) {
                            return $data->approved_at;
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_at;
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('approve_status', function ($item) {
                        if ($item->approve_status === null) {
                            return '<span class="badge bg-warning">Pending</span>';
                        } elseif ($item->approve_status === 1) {
                            return '<span class="badge bg-success">Approved</span>';
                        } elseif ($item->approve_status === 0) {
                            return '<span class="badge bg-danger">Rejected</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
                        }
                    })
                    ->addColumn('status', function ($item) {
                        if ($item->status === 'pending') {
                            return '<span class="badge bg-warning">Pending</span>';
                        } elseif ($item->status === 'running') {
                            return '<span class="badge bg-success">Running</span>';
                        } elseif ($item->status === 'expired') {
                            return '<span class="badge bg-danger">Expired</span>';
                        } elseif ($item->status === 'stopped') {
                            return '<span class="badge bg-danger">Stopped</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-scheduled_payment-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-scheduled_payment-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-scheduled_payment-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.scheduled_payment.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-scheduled_payment-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-scheduled_payment-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        }
                        if ($data->approve_status === 1 && $data->status === 'pending') {
                            if (auth()->user()->can('finance-finance-scheduled_payment-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.scheduled_payment.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                        }
                        if ($data->approve_status === 1 && $data->status === 'running') {
                            if (auth()->user()->can('finance-finance-scheduled_payment-stop')) {
                                $buttons .= ' <button class="btn btn-outline-primary btn-sm btn-stop" data-id=\'' . $data['id'] . '\'><i class="ri-stop-fill"></i></button> ';
                            }
                        }
                        if ($data->approve_status === 1 && $data->status === 'stopped') {
                            if (auth()->user()->can('finance-finance-scheduled_payment-start')) {
                                $buttons .= ' <button class="btn btn-outline-secondary btn-sm btn-start" data-id=\'' . $data['id'] . '\'><i class="ri-play-fill"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'approve_status', 'status'])
                    ->make(true);
            }
            $branches = Branch::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            $suppliers = FinanceSupplier::where('type', 'other')->get();
            return view('finance::scheduled_payment', compact('branches', 'gls', 'suppliers'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('finance::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ScheduledPaymentRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $scheduled_payment = new FinanceScheduledPayment();
            $scheduled_payment->from_branch_id = Auth::user()->branch_id;
            $scheduled_payment->supplier_id = $request->supplier_id;
            $scheduled_payment->description = $request->description;
            $scheduled_payment->frequency = $request->frequency;
            $scheduled_payment->start_date = $request->start_date;
            $scheduled_payment->payment_date = $request->start_date;
            $scheduled_payment->expiry_date = $request->expiry_date;
            $scheduled_payment->is_variable = $request->is_variable;
            $scheduled_payment->payment_amount = $request->payment_amount;
            $scheduled_payment->created_by = Auth::user()->id;
            $scheduled_payment->save();

            $total_amount = 0;
            foreach ($request->debit_gl_id as $key => $debit_gl_id) {
                $total_amount += $request->amount[$key];

                $scheduled_payment_details = new FinanceScheduledPaymentDetail();
                $scheduled_payment_details->scheduled_payment_id = $scheduled_payment->id;
                $scheduled_payment_details->to_branch_id = $request->to_branch_id[$key];
                $scheduled_payment_details->debit_gl_id = $debit_gl_id;
                $scheduled_payment_details->amount = $request->amount[$key];
                $scheduled_payment_details->reference = $request->reference[$key];
                $scheduled_payment_details->save();
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Created Scheduled Payment', 'status' => true]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('finance::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('finance::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ScheduledPaymentRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $scheduled_payment = FinanceScheduledPayment::find($id);
            $scheduled_payment->update([
                'supplier_id' => $request->supplier_id,
                'description' => $request->description,
                'frequency' => $request->frequency,
                'start_date' => $request->start_date,
                'payment_date' => $request->start_date,
                'expiry_date' => $request->expiry_date,
                'is_variable' => $request->is_variable,
                'payment_amount' => $request->payment_amount,
                'updated_by' => Auth::user()->id,
            ]);

            FinanceScheduledPaymentDetail::where('scheduled_payment_id', $scheduled_payment->id)->delete();

            $total_amount = 0;
            foreach ($request->debit_gl_id as $key => $debit_gl_id) {
                $total_amount += $request->amount[$key];
                $scheduled_payment_details = new FinanceScheduledPaymentDetail();
                $scheduled_payment_details->scheduled_payment_id = $scheduled_payment->id;
                $scheduled_payment_details->to_branch_id = $request->to_branch_id[$key];
                $scheduled_payment_details->debit_gl_id = $debit_gl_id;
                $scheduled_payment_details->amount = $request->amount[$key];
                $scheduled_payment_details->reference = $request->reference[$key];
                $scheduled_payment_details->save();

            }

            DB::commit();
            return response()->json(['message' => 'Successfully Updated Scheduled Payment', 'status' => true]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $scheduled_payment = FinanceScheduledPayment::find($id);

            FinanceScheduledPaymentDetail::where('scheduled_payment_id', $scheduled_payment->id)->delete();

            $scheduled_payment->deleted_by = Auth::user()->id;
            $scheduled_payment->save();
            $scheduled_payment->delete();

            if ($scheduled_payment) {
                return response()->json(['message' => 'Successfully Deleted Scheduled Payment', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve(Request $request, $id)
    {
        try {
            $scheduled_payment = FinanceScheduledPayment::find($id);
            $scheduled_payment->approve_status = 1;
            $scheduled_payment->approve_comment = $request->reason;
            $scheduled_payment->approved_by = Auth::user()->id;
            $scheduled_payment->approved_at = now();
            $scheduled_payment->save();

            return response()->json(['message' => 'Successfully Approved Scheduled Payment', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject(Request $request, $id)
    {
        try {
            $scheduled_payment = FinanceScheduledPayment::find($id);
            $scheduled_payment->approve_status = 0;
            $scheduled_payment->approve_comment = $request->reason;
            $scheduled_payment->rejected_by = Auth::user()->id;
            $scheduled_payment->rejected_at = now();
            $scheduled_payment->save();

            return response()->json(['message' => 'Successfully Rejected Scheduled Payment', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function start(Request $request, $id)
    {
        try {
            $scheduled_payment = FinanceScheduledPayment::find($id);
            $scheduled_payment->status = 'running';
            $scheduled_payment->payment_date = $request->date;
            $scheduled_payment->save();

            return response()->json(['message' => 'Successfully Started Scheduled Payment', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function stop($id)
    {
        try {
            $scheduled_payment = FinanceScheduledPayment::find($id);
            $scheduled_payment->status = 'stopped';
            $scheduled_payment->save();

            return response()->json(['message' => 'Successfully Stopped Scheduled Payment', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
