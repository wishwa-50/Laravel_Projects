<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Http\Requests\JournalEntryRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceJournalEntryApproval;
use Modules\Finance\app\Models\FinanceJournalEntryDetail;
use Modules\Finance\app\Models\FinanceJournalEntryHeader;
use Modules\Finance\app\Models\FinanceJournalEntryReverse;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use stdClass;
use Yajra\DataTables\DataTables;

class FinanceJournalEntriesController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-journal_entries-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-journal_entries-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-journal_entries-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-journal_entries-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-journal_entries-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-journal_entries-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceJournalEntryHeader::with('journal_entry_detail', 'journal_entry_detail.branch', 'created_user', 'journal_entry_detail.gl_account');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('ref_no', function ($data) {
                        return $data->ref_no ? 'JET-' . str_pad($data->ref_no, 5, '0', STR_PAD_LEFT) : '';
                    })
                    ->addColumn('created_by', function ($data) {
                        return $data->created_user->name ?? '-';
                    })
                    ->addColumn('created_date', function ($data) {
                        return $data->created_date ? date('Y-m-d', strtotime($data->created_date)) : '';
                    })
                    ->addColumn('approved_by', function ($data) {
                        if ($data->first_approve_status === 1 && $data->approve_status === null) {
                            return $data->first_approved_user->name ?? '';
                        } elseif ($data->approve_status === 1) {
                            return $data->approved_user->name ?? '';
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_user->name ?? '';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('approved_date', function ($data) {
                        if ($data->first_approve_status === 1 && $data->approve_status === null) {
                            return $data->first_approved_date;
                        } elseif ($data->approve_status === 1) {
                            return $data->approved_date;
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_date;
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('status', function ($item) {
                        if ($item->approve_status === null && $item->first_approve_status === null) {
                            return '<span class="badge bg-warning">Pending</span>';
                        } elseif ($item->first_approve_status === 1 && $item->approve_status === null) {
                            return '<span class="badge bg-success">First Approved</span>';
                        } elseif ($item->approve_status === 1) {
                            return '<span class="badge bg-success">Approved</span>';
                        } elseif ($item->approve_status === 0) {
                            return '<span class="badge bg-danger">Rejected</span>';
                        } elseif ($item->approve_status === 2) {
                            return '<span class="badge bg-danger">Reversed</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-journal_entries-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->first_approve_status === null && $data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-journal_entries-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-journal_entries-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.journal_entries.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $branches = Branch::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            return view('finance::journal_entries', compact('branches', 'gls', 'ref_no'));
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
    public function store(JournalEntryRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $journal_entry_header = new FinanceJournalEntryHeader();
            $ref_no =  FinanceGlTransaction::maxReferenceNo() + 1;

            $journal_entry_header->ref_no = $ref_no;
            $journal_entry_header->description = $request->description;
            $journal_entry_header->created_by =  Auth::user()->id;
            $journal_entry_header->created_date = $request->date ?? now()->format('Y-m-d H:i:s');
            $journal_entry_header->save();

            $debit_total_amount = 0;
            $credit_total_amount = 0;
            foreach ($request->gl_id as $key => $gl_id) {
                $debit_total_amount += $request->debit_amount[$key];
                $credit_total_amount += $request->credit_amount[$key];

                $journal_entry_detail = new FinanceJournalEntryDetail();
                $journal_entry_detail->journal_entry_id = $journal_entry_header->id;
                $journal_entry_detail->branch_id = $request->branch_id[$key] ?? Auth::user()->branch_id;
                $journal_entry_detail->gl_id = $gl_id;
                $journal_entry_detail->credit_amount = $request->credit_amount[$key];
                $journal_entry_detail->debit_amount = $request->debit_amount[$key];
                $journal_entry_detail->remarks = $request->remarks[$key];
                $journal_entry_detail->save();

                if ($request->credit_amount[$key] != null) {
                    $transaction_type = 'CR';
                    $transaction_amount = $request->credit_amount[$key];
                } elseif ($request->debit_amount[$key] != null) {
                    $transaction_type = 'DR';
                    $transaction_amount = $request->debit_amount[$key];
                }

                $gl_transaction = $this->storeGlTransaction(
                    $request->gl_id[$key],
                    $journal_entry_detail->branch_id,
                    $ref_no,
                    $journal_entry_header->description,
                    $transaction_type,
                    'JET',
                    $transaction_amount,
                    '',
                    $request->date
                );

                if (!$gl_transaction['success']) {
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }

                /* Inter Bank Transaction */
                $from_branch = Auth::user()->branch_id;
                $to_branch = $journal_entry_detail->branch_id;
                $description = $journal_entry_header->description;
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = $transaction_type;
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'JETIT', $transaction_amount, null, $request->date);

                    if (!$interBranchGlTransaction['success']) {
                        return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    }
                }
                /* ********************** */
            }

            $journal_entry_header->total_amount = $debit_total_amount;
            $journal_entry_header->save();

            DB::commit();
            return response()->json(['message' => 'Successfully Created Journal Entry', 'status' => true]);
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
    public function update(JournalEntryRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $journal_entry_header = FinanceJournalEntryHeader::find($id);
            $journal_entry_header->update([
                'description' => $request->description,
                'updated_date' => now(),
                'updated_by' => Auth::user()->id,
            ]);

            $ref_no = $journal_entry_header->ref_no;
            $journal_entry_detail = FinanceJournalEntryDetail::where('journal_entry_id', $journal_entry_header->id)->delete();
            $gl_transaction = $this->deleteGlTransaction($ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $data = [];
            $debit_total_amount = 0;
            $credit_total_amount = 0;
            foreach ($request->gl_id as $key => $gl_id) {
                $debit_total_amount += $request->debit_amount[$key];
                $credit_total_amount += $request->credit_amount[$key];

                $journal_entry_detail = new FinanceJournalEntryDetail();
                $journal_entry_detail->journal_entry_id = $journal_entry_header->id;
                $journal_entry_detail->branch_id = $request->branch_id[$key];
                $journal_entry_detail->gl_id = $gl_id;
                $journal_entry_detail->credit_amount = $request->credit_amount[$key];
                $journal_entry_detail->debit_amount = $request->debit_amount[$key];
                $journal_entry_detail->remarks = $request->remarks[$key];
                $journal_entry_detail->save();

                if ($request->credit_amount[$key] != null) {
                    $transaction_type = 'CR';
                    $transaction_amount = $request->credit_amount[$key];
                } elseif ($request->debit_amount[$key] != null) {
                    $transaction_type = 'DR';
                    $transaction_amount = $request->debit_amount[$key];
                }

                $gl_transaction = $this->storeGlTransaction(
                    $request->gl_id[$key],
                    $journal_entry_detail->branch_id,
                    $ref_no,
                    $journal_entry_header->description,
                    $transaction_type,
                    'JET',
                    $transaction_amount,
                    '',
                    $request->date
                );

                if (!$gl_transaction['success']) {
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }

                /* Inter Bank Transaction */
                $from_branch = Auth::user()->branch_id;
                $to_branch = $journal_entry_detail->branch_id;
                $description = $journal_entry_header->description;
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = $transaction_type;
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'JETIT', $transaction_amount, null, $request->date);

                    if (!$interBranchGlTransaction['success']) {
                        return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    }
                }
                /* ********************** */
            }

            $journal_entry_header->total_amount = $debit_total_amount;
            $journal_entry_header->save();

            DB::commit();
            return response()->json(['message' => 'Successfully Created Journal Entry', 'status' => true]);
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
            $journal_entry_header = FinanceJournalEntryHeader::find($id);
            $journal_entry_header->deleted_by = Auth::user()->id;
            $journal_entry_header->save();

            FinanceJournalEntryDetail::where('journal_entry_id', $id)->delete();

            $journal_entry_header->delete();

            $this->deleteGlTransaction($journal_entry_header->ref_no);

            if ($journal_entry_header) {
                return response()->json(['message' => 'Successfully Deleted Journal Entry', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approval(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceJournalEntryHeader::with('journal_entry_detail', 'journal_entry_detail.branch', 'created_user', 'journal_entry_detail.gl_account');
                $data = $data->whereNull('approve_status');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('ref_no', function ($data) {
                        return $data->ref_no ? 'JET-' . str_pad($data->ref_no, 5, '0', STR_PAD_LEFT) : '';
                    })
                    ->addColumn('created_by', function ($data) {
                        return $data->created_user->name ?? '-';
                    })
                    ->addColumn('created_date', function ($data) {
                        return $data->created_date ? date('Y-m-d', strtotime($data->created_date)) : '';
                    })
                    ->addColumn('approved_by', function ($data) {
                        if ($data->first_approve_status === 1 && $data->approve_status === null) {
                            return $data->first_approved_user->name ?? '';
                        } elseif ($data->approve_status === 1) {
                            return $data->approved_user->name ?? '';
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_user->name ?? '';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('approved_date', function ($data) {
                        if ($data->first_approve_status === 1 && $data->approve_status === null) {
                            return $data->first_approved_date;
                        } elseif ($data->approve_status === 1) {
                            return $data->approved_date;
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_date;
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('status', function ($item) {
                        if ($item->approve_status === null && $item->first_approve_status === null) {
                            return '<span class="badge bg-warning">Pending</span>';
                        } elseif ($item->first_approve_status === 1 && $item->approve_status === null) {
                            return '<span class="badge bg-success">First Approved</span>';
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
                        if (auth()->user()->can('finance-finance-journal_entries-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->first_approve_status === null && $data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-journal_entries-first_approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-first_approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                        }
                        if ($data->first_approve_status === 1 && $data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-journal_entries-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-journal_entries-reject')) {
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
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            return view('finance::journal_entry_approvals', compact('branches', 'gls', 'ref_no'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function first_approve($id, Request $request)
    {
        DB::beginTransaction();
        try {
            $journal_entry_header = FinanceJournalEntryHeader::find($id);
            $journal_entry_header->reason = $request->reason;
            $journal_entry_header->first_approve_status = 1;
            $journal_entry_header->first_approved_by = Auth::user()->id;
            $journal_entry_header->first_approved_date = now();
            $journal_entry_header->save();

            $journal_entry_approval = FinanceJournalEntryApproval::create([
                'journal_entry_id' => $journal_entry_header->id,
                'user_id' => Auth::id(),
                'datetime' => now(),
                'approved_status' => 1,
                'comment' => $request->reason,
                'ip' => $request->ip(),
                'approval' => 1,
            ]);

            DB::commit();
            return response()->json(['message' => 'Successfully Done First Approval Journal Entry', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve($id, Request $request)
    {
        DB::beginTransaction();
        try {
            $journal_entry_header = FinanceJournalEntryHeader::find($id);
            $journal_entry_header->reason = $request->reason;
            $journal_entry_header->approve_status = 1;
            $journal_entry_header->approved_by = Auth::user()->id;
            $journal_entry_header->approved_date = now();
            $journal_entry_header->save();

            $journal_entry_approval = FinanceJournalEntryApproval::create([
                'journal_entry_id' => $journal_entry_header->id,
                'user_id' => Auth::id(),
                'datetime' => now(),
                'approved_status' => 1,
                'comment' => $request->reason,
                'ip' => $request->ip(),
                'approval' => 1,
            ]);

            $this->approveOrRejectGlTransaction($journal_entry_header->ref_no, 1);

            DB::commit();
            return response()->json(['message' => 'Successfully Approved Journal Entry', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject($id, Request $request)
    {
        try {
            $journal_entry_header = FinanceJournalEntryHeader::find($id);
            $journal_entry_header->reason = $request->reason;
            $journal_entry_header->approve_status = 0;
            $journal_entry_header->rejected_by = Auth::user()->id;
            $journal_entry_header->rejected_date = now();
            $journal_entry_header->save();

            $journal_entry_approval = FinanceJournalEntryApproval::create([
                'journal_entry_id' => $journal_entry_header->id,
                'user_id' => Auth::id(),
                'datetime' => now(),
                'approved_status' => 0,
                'comment' => $request->reason,
                'ip' => $request->ip(),
            ]);

            $this->approveOrRejectGlTransaction($journal_entry_header->ref_no, 0);

            return response()->json(['message' => 'Successfully Rejected Journal Entry', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reversal(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceJournalEntryHeader::with('journal_entry_detail', 'journal_entry_detail.branch', 'created_user', 'journal_entry_detail.gl_account');
                $data = $data->where('approve_status', 1)->orWhere('is_reversed', 1);
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('ref_no', function ($data) {
                        return $data->ref_no ? 'JET-' . str_pad($data->ref_no, 5, '0', STR_PAD_LEFT) : '';
                    })
                    ->addColumn('created_by', function ($data) {
                        return $data->created_user->name ?? '-';
                    })
                    ->addColumn('created_date', function ($data) {
                        return $data->created_date ? date('Y-m-d', strtotime($data->created_date)) : '';
                    })
                    ->addColumn('approved_by', function ($data) {
                        if ($data->approve_status === 1) {
                            return $data->approved_user->name ?? '';
                        } elseif ($data->approve_status === null && $data->is_reversed === 1) {
                            return $data->journal_entry_reverse->user->name;
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('approved_date', function ($data) {
                        if ($data->approve_status === 1) {
                            return $data->approved_date;
                        } elseif ($data->approve_status === null && $data->is_reversed === 1) {
                            return $data->journal_entry_reverse->reversed_at;
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('status', function ($item) {
                        if ($item->approve_status === 1) {
                            return '<span class="badge bg-success">Approved</span>';
                        } elseif ($item->approve_status === null && $item->is_reversed === 1) {
                            return '<span class="badge bg-warning">Reversed</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-journal_entries-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === 1) {
                            if (auth()->user()->can('finance-finance-journal_entries-reverse')) {
                                $buttons .= ' <button class="btn btn-outline-warning btn-xs btn-reverse" data-id=\'' . $data['id'] . '\'>Reverse</button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $branches = Branch::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            return view('finance::journal_entry_reverse', compact('branches', 'gls', 'ref_no'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
