<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceJournalEntryHeader;
use Modules\Finance\app\Models\FinanceJournalEntryReverse;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Yajra\DataTables\DataTables;

class FinanceJournalEntryReverseController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-journal_entries-reverse', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-journal_entries-reverse', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-journal_entries-reverse_first_approve', ['only' => ['first_approve']]);
        $this->middleware('permission:finance-finance-journal_entries-reverse_approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-journal_entries-reverse_reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceJournalEntryHeader::with('journal_entry_detail', 'journal_entry_detail.branch', 'created_user', 'journal_entry_detail.gl_account');
                $data = $data->where('approve_status', 1)
                    ->where(function ($q) {
                        $q->where('is_reversed', 2)->orWhereNull('is_reversed');
                    });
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
                        if ($item->approve_status === 1 && $item->is_reversed === null) {
                            return '<span class="badge bg-success">Approved</span>';
                        } elseif ($item->approve_status === 1 && $item->is_reversed === 2) {
                            return '<span class="badge bg-warning">Pending Reverse</span>';
                        } elseif ($item->approve_status === null && $item->is_reversed === 1) {
                            return '<span class="badge bg-secondary">Reversed</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-journal_entries-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === 1 && $data->is_reversed === null) {
                            if (auth()->user()->can('finance-finance-journal_entries-reverse')) {
                                $buttons .= ' <button class="btn btn-outline-secondary btn-sm btn-reverse" data-id=\'' . $data['id'] . '\'><i class="ri-arrow-go-back-fill" title="reverse"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $branches = Branch::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            return view('finance::journal_entry_reverse', compact('branches', 'gls'));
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
    public function store($id, Request $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;

            $journal_entry_header = FinanceJournalEntryHeader::find($id);
            $journal_entry_header->is_reversed = 2;
            $journal_entry_header->save();

            $journal_entry_reversal = FinanceJournalEntryReverse::create([
                'journal_entry_id' => $journal_entry_header->id,
                'reversed_by' => Auth::id(),
                'reversed_at' => now(),
                'reversed_status' => 1,
                'comment' => $request->reason,
                'ip' => $request->ip(),
                'ref_no' => $ref_no,
            ]);

            $gl_transaction = $this->returnGlTransaction($journal_entry_header->ref_no, $ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Approved Credit Debit Note', 'status' => true]);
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
    public function update(Request $request, $id): \Illuminate\Http\JsonResponse {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}

    public function approval(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceJournalEntryReverse::with('journal_entry_header', 'journal_entry_header.journal_entry_detail', 'journal_entry_header.journal_entry_detail.branch', 'user', 'journal_entry_header.journal_entry_detail.gl_account');
                $data = $data->whereNull('approve_status');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('ref_no', function ($data) {
                        return $data->journal_entry_header->ref_no ?? '';
                    })
                    ->addColumn('description', function ($data) {
                        return $data->journal_entry_header->description ?? '';
                    })
                    ->addColumn('total_amount', function ($data) {
                        return $data->journal_entry_header->total_amount ?? '';
                    })
                    ->addColumn('reversed_by', function ($data) {
                        return $data->user->name ?? '';
                    })
                    ->addColumn('reversed_at', function ($data) {
                        return $data->reversed_at ?? '';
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
                            return $data->first_approved_at;
                        } elseif ($data->approve_status === 1) {
                            return $data->approved_at;
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_at;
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
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data->journal_entry_header) . '\'><i class="ri-eye-fill"></i></button>';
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
            return view('finance::journal_entry_reverse_approvals', compact('branches', 'gls'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function first_approve($id, Request $request)
    {
        DB::beginTransaction();
        try {
            $journal_entry_reverse = FinanceJournalEntryReverse::find($id);
            $journal_entry_reverse->reason = $request->reason;
            $journal_entry_reverse->first_approve_status = 1;
            $journal_entry_reverse->first_approved_by = Auth::user()->id;
            $journal_entry_reverse->first_approved_at = now();
            $journal_entry_reverse->save();

            DB::commit();
            return response()->json(['message' => 'Successfully Done First Approval of Journal Entry Reverse', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve($id, Request $request)
    {
        DB::beginTransaction();
        try {
            $journal_entry_reverse = FinanceJournalEntryReverse::find($id);
            $journal_entry_reverse->approve_status = 1;
            $journal_entry_reverse->approved_by = Auth::id();
            $journal_entry_reverse->approved_at = now();
            $journal_entry_reverse->reason = 'Reversed';
            $journal_entry_reverse->save();

            $journal_entry_header = FinanceJournalEntryHeader::find($journal_entry_reverse->journal_entry_id);
            $journal_entry_header->first_approve_status = null;
            $journal_entry_header->first_approved_by = null;
            $journal_entry_header->first_approved_date = null;
            $journal_entry_header->approve_status = 2;
            $journal_entry_header->approved_by = Auth::id();
            $journal_entry_header->approved_date = now();
            $journal_entry_header->is_reversed = 1;
            $journal_entry_header->reason = $request->reason;
            $journal_entry_header->save();

            $this->approveOrRejectGlTransaction($journal_entry_reverse->ref_no, 1);

            DB::commit();
            return response()->json(['message' => 'Successfully Approved Journal Entry Reverse', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject($id, Request $request)
    {
        try {
            $journal_entry_reverse = FinanceJournalEntryReverse::find($id);
            $journal_entry_reverse->reason = $request->reason;
            $journal_entry_reverse->approve_status = 0;
            $journal_entry_reverse->rejected_by = Auth::user()->id;
            $journal_entry_reverse->rejected_at = now();
            $journal_entry_reverse->save();

            $this->approveOrRejectGlTransaction($journal_entry_reverse->ref_no, 0);

            return response()->json(['message' => 'Successfully Rejected Journal Entry Reverse', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
