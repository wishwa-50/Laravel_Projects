<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Http\Requests\CrediDebitNoteRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceCreditDebitNoteDetail;
use Modules\Finance\app\Models\FinanceCreditDebitNoteHeader;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceSupplier;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use stdClass;
use Yajra\DataTables\DataTables;

class FinanceCreditDebitNoteController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-credit_debit_note-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-credit_debit_note-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-credit_debit_note-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-credit_debit_note-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-credit_debit_note-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-credit_debit_note-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceCreditDebitNoteHeader::with('credit_debit_note_detail', 'credit_debit_note_detail.branch', 'credit_debit_note_detail.gl_account');
                return DataTables::of($data)
                    ->addIndexColumn()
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
                            return $data->approved_date;
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_date;
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('status', function ($item) {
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
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-credit_debit_note-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-credit_debit_note-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-credit_debit_note-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.credit_debit_note.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-credit_debit_note-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-credit_debit_note-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $branches = Branch::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            return view('finance::credit_debit_note', compact('branches', 'gls'));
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
    public function store(CrediDebitNoteRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $credit_debit_note_header = new FinanceCreditDebitNoteHeader();

            $ref_no =  FinanceGlTransaction::maxReferenceNo() + 1;

            $credit_debit_note_header->ref_no = $ref_no;
            $credit_debit_note_header->created_by =  Auth::user()->id;
            $credit_debit_note_header->created_date = now();
            $credit_debit_note_header->save();

            foreach ($request->type as $key => $type) {
                $credit_debit_note_detail = new FinanceCreditDebitNoteDetail();
                $credit_debit_note_detail->branch_id = $request->branch_id[$key];
                $credit_debit_note_detail->credit_debit_note_id = $credit_debit_note_header->id;
                $credit_debit_note_detail->type = $type;
                $credit_debit_note_detail->gl_id = $request->gl_id[$key];
                $credit_debit_note_detail->amount = $request->amount[$key];
                $credit_debit_note_detail->remarks = $request->remarks[$key];
                $credit_debit_note_detail->save();

                $gl_transaction = $this->storeGlTransaction(
                    $request->gl_id[$key],
                    $request->branch_id[$key],
                    $ref_no,
                    $credit_debit_note_detail->remarks,
                    $type,
                    'CDN',
                    $request->amount[$key],
                    ''
                );

                if (!$gl_transaction['success']) {
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }

                /* Inter Bank Transaction */
                $from_branch = Auth::user()->branch_id;
                $to_branch = $request->branch_id[$key];
                $description = $credit_debit_note_detail->remarks;
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = $type;
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'CDNIT', $request->amount[$key]);

                    if (!$interBranchGlTransaction['success']) {
                        return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    }
                }
                /* ********************** */
            }


            DB::commit();
            return response()->json(['message' => 'Successfully Created Credit Debit Note', 'status' => true]);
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
    public function update(CrediDebitNoteRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $credit_debit_note_header = FinanceCreditDebitNoteHeader::find($id);
            $credit_debit_note_header->update([
                'updated_date' => now(),
                'updated_by' => Auth::user()->id,
            ]);

            $ref_no = $credit_debit_note_header->ref_no;
            $credit_debit_note_detail = FinanceCreditDebitNoteDetail::where('credit_debit_note_id', $credit_debit_note_header->id)->delete();
            $gl_transaction = $this->deleteGlTransaction($ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $data = [];
            foreach ($request->type as $key => $type) {
                $credit_debit_note_detail = new FinanceCreditDebitNoteDetail();
                $credit_debit_note_detail->credit_debit_note_id = $credit_debit_note_header->id;
                $credit_debit_note_detail->branch_id = $request->branch_id[$key];
                $credit_debit_note_detail->type = $type;
                $credit_debit_note_detail->gl_id = $request->gl_id[$key];
                $credit_debit_note_detail->amount = $request->amount[$key];
                $credit_debit_note_detail->remarks = $request->remarks[$key];
                $credit_debit_note_detail->save();

                $gl_transaction = $this->storeGlTransaction(
                    $request->gl_id[$key],
                    $request->branch_id[$key],
                    $ref_no,
                    $credit_debit_note_detail->remarks,
                    $type,
                    'CDN',
                    $request->amount[$key],
                    ''
                );

                if (!$gl_transaction['success']) {
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }

                /* Inter Bank Transaction */
                $from_branch = Auth::user()->branch_id;
                $to_branch = $request->branch_id[$key];
                $description = $credit_debit_note_detail->remarks;
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = $type;
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'CDNIT', $request->amount[$key]);

                    if (!$interBranchGlTransaction['success']) {
                        return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    }
                }
                /* ********************** */
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Created Credit Debit Note', 'status' => true]);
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
            $credit_debit_note_header = FinanceCreditDebitNoteHeader::find($id);
            $credit_debit_note_header->deleted_by = Auth::user()->id;
            $credit_debit_note_header->save();

            FinanceCreditDebitNoteDetail::where('credit_debit_note_id', $id)->delete();

            $credit_debit_note_header->delete();

            $this->deleteGlTransaction($credit_debit_note_header->ref_no);

            if ($credit_debit_note_header) {
                return response()->json(['message' => 'Successfully Deleted Credit Debit Note', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve($id)
    {
        try {
            $credit_debit_note_header = FinanceCreditDebitNoteHeader::find($id);
            $credit_debit_note_header->approve_status = 1;
            $credit_debit_note_header->approved_by = Auth::user()->id;
            $credit_debit_note_header->approved_date = now();
            $credit_debit_note_header->save();

            $this->approveOrRejectGlTransaction($credit_debit_note_header->ref_no, 1);

            return response()->json(['message' => 'Successfully Approved Credit Debit Note', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject($id)
    {
        try {
            $credit_debit_note_header = FinanceCreditDebitNoteHeader::find($id);
            $credit_debit_note_header->approve_status = 0;
            $credit_debit_note_header->rejected_by = Auth::user()->id;
            $credit_debit_note_header->rejected_date = now();
            $credit_debit_note_header->save();

            $this->approveOrRejectGlTransaction($credit_debit_note_header->ref_no, 0);

            return response()->json(['message' => 'Successfully Rejected Credit Debit Note', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
