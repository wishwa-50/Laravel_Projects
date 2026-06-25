<?php

namespace Modules\Pawning\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Pawning\app\Http\Requests\LoanApprovalRequest;
use Modules\Pawning\app\Models\PawningLoan;
use Yajra\DataTables\DataTables;

class LoanCancelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query =  PawningLoan::with(
                    'customer',
                    'product.early_settlements',
                    'type',
                    'articles.conditions.condition_names',
                    'articles.category',
                    'articles.sub_category',
                    'articles.actual_ct',
                    'articles.densimeter_ct',
                    'product.rates',
                    'product.charges.charge',
                    'period'
                )
                    ->whereIn('loan_status', ['0', '6'])
                    ->latest('id')
                    ->when($request->filled('from'), function ($query) use ($request) {
                        $query->whereDate('created_at', '>=', $request->from);
                    })
                    ->when($request->filled('to'), function ($query) use ($request) {
                        $query->whereDate('created_at', '<=', $request->to);
                    })
                    ->when($request->filled('loan_code'), function ($query) use ($request) {
                        $query->where('code', $request->loan_code);
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        });
                    })
                    ->when($request->filled('customer_code'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('code', $request->customer_code);
                        });
                    });
                if ($request->has('search') && !empty($request->input('search')['value'])) {
                    $searchValue = $request->input('search')['value'];

                    $query->when($searchValue, function ($subquery) use ($searchValue) {
                        $subquery->orWhereHas('customer', function ($query) use ($searchValue) {
                            $query->where('name_with_initial', 'like', '%' . $searchValue . '%');
                        })
                            ->orWhereHas('customer', function ($query) use ($searchValue) {
                                $query->where('code', 'like', '%' . $searchValue . '%');
                            })
                            ->orWhereHas('product', function ($query) use ($searchValue) {
                                $query->where('product_id', 'like', '%' . $searchValue . '%');
                            })
                            ->orWhere('code', 'like', '%' . $searchValue . '%')
                            ->orWhere('max_loan_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('loan_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('interest_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('created_date', 'like', '%' . $searchValue . '%');
                    });
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('name_with_initial', function ($row) {
                        return $row->customer->name_with_initial ?? '';
                    })
                    ->addColumn('nic', function ($row) {
                        return $row->customer->nic ?? '';
                    })
                    ->addColumn('product_name', function ($row) {
                        return $row->product->name ?? '';
                    })
                    ->addColumn('customer_code', function ($row) {
                        return $row->customer->code ?? '';
                    })
                    ->addColumn('is_approved', function ($row) {
                        return $row->is_approved == 1 ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-warning">Pending</span>';
                    })
                    ->addColumn('loan_status', function ($row) {
                        $loan_status = '<span class="badge bg-warning">Pending</span>';
                        if ($row->loan_status == 1) {
                            $loan_status = '<span class="badge bg-primary">Active</span>';
                        }
                        if ($row->loan_status == 2) {
                            $loan_status = '<span class="badge bg-danger">Canceled</span>';
                        }
                        if ($row->loan_status == 3) {
                            $loan_status = '<span class="badge bg-warning">Matured</span>';
                        }
                        if ($row->loan_status == 4) {
                            $loan_status = '<span class="badge bg-secondary">Settled</span>';
                        }
                        if ($row->loan_status == 5) {
                            $loan_status = '<span class="badge bg-danger">Rejected</span>';
                        }
                        if ($row->loan_status == 6) {
                            $loan_status = '<span class="badge bg-warning">Pending Cancel</span>';
                        }
                        return $loan_status;
                    })
                    ->addColumn('is_cash_issue', function ($row) {
                        return $row->is_cash_issue == 1 ? '<span class="badge bg-dark">Cash issued</span>' : '<span class="badge bg-warning">Pending</span>';
                    })
                    ->addColumn('action', function ($row) {
                        $buttons = '';
                        // if (auth()->user()->can('create-user')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanContentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($row) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        // }
                        // if (auth()->user()->can('delete-user')) {
                        if ($row->loan_status == 6 || $row->loan_status == 0) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanApproveRejectModal" class="btn btn-success btn-sm btn-reject my-1" data-id=\'' . json_encode($row->id) . '\'>Approve</button> ';
                        }
                        // }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'is_approved', 'loan_status', 'is_cash_issue'])
                    ->make(true);
            }
            return view('pawning::loan.cancel');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function pawning_get_loan_cancel_list(Request $request)
    {
        try {

            if ($request->ajax()) {
                $query = PawningLoan::with(
                    'customer',
                    'product.early_settlements',
                    'type',
                    'articles.conditions.condition_names',
                    'articles.category',
                    'articles.sub_category',
                    'articles.actual_ct',
                    'articles.densimeter_ct',
                    'product.rates',
                    'product.charges.charge',
                    'period'
                )
                    ->where('is_approved', '1')
                    ->whereNotIn('loan_status', [2, 5])
                    ->latest('id')
                    ->when($request->filled('from'), function ($query) use ($request) {
                        $query->whereDate('created_at', '>=', $request->from);
                    })
                    ->when($request->filled('to'), function ($query) use ($request) {
                        $query->whereDate('created_at', '<=', $request->to);
                    })
                    ->when($request->filled('loan_code'), function ($query) use ($request) {
                        $query->where('code', $request->loan_code);
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        });
                    })
                    ->when($request->filled('customer_code'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('code', $request->customer_code);
                        });
                    });
                if ($request->has('search') && !empty($request->input('search')['value'])) {
                    $searchValue = $request->input('search')['value'];

                    $query->when($searchValue, function ($subquery) use ($searchValue) {
                        $subquery->orWhereHas('customer', function ($query) use ($searchValue) {
                            $query->where('name_with_initial', 'like', '%' . $searchValue . '%');
                        })
                            ->orWhereHas('customer', function ($query) use ($searchValue) {
                                $query->where('code', 'like', '%' . $searchValue . '%');
                            })
                            ->orWhereHas('product', function ($query) use ($searchValue) {
                                $query->where('product_id', 'like', '%' . $searchValue . '%');
                            })
                            ->orWhere('code', 'like', '%' . $searchValue . '%')
                            ->orWhere('max_loan_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('loan_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('interest_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('created_date', 'like', '%' . $searchValue . '%');
                    });
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('name_with_initial', function ($row) {
                        return $row->customer->name_with_initial ?? '';
                    })
                    ->addColumn('nic', function ($row) {
                        return $row->customer->nic ?? '';
                    })
                    ->addColumn('product_name', function ($row) {
                        return $row->product->name ?? '';
                    })
                    ->addColumn('is_approved', function ($row) {
                        return $row->is_approved == 1 ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-warning">Pending</span>';
                    })
                    ->addColumn('is_cash_issue', function ($row) {
                        return $row->is_cash_issue == 1 ? '<span class="badge bg-dark">Cash issued</span>' : '<span class="badge bg-warning">Pending</span>';
                    })
                    ->addColumn('loan_status', function ($row) {
                        $loan_status = '<span class="badge bg-warning">Pending</span>';
                        if ($row->loan_status == 1) {
                            $loan_status = '<span class="badge bg-primary">Active</span>';
                        }
                        if ($row->loan_status == 2) {
                            $loan_status = '<span class="badge bg-danger">Canceled</span>';
                        }
                        if ($row->loan_status == 3) {
                            $loan_status = '<span class="badge bg-warning">Matured</span>';
                        }
                        if ($row->loan_status == 4) {
                            $loan_status = '<span class="badge bg-secondary">Settled</span>';
                        }
                        if ($row->loan_status == 5) {
                            $loan_status = '<span class="badge bg-danger">Rejected</span>';
                        }
                        if ($row->loan_status == 6) {
                            $loan_status = '<span class="badge bg-warning">Pending Cancel</span>';
                        }
                        return $loan_status;
                    })
                    ->addColumn('action', function ($row) {
                        $buttons = '';
                        if (auth()->user()->can('pawning-application-facility-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanContentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($row) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if ($row->day_count_early <= 0 && $row->loan_status != 2) {
                            if ($row->loan_status != 6) {
                                if (auth()->user()->can('pawning-operation-facility-cancel')) {
                                    $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanApproveRejectModal" class="btn btn-danger btn-sm btn-reject my-1" data-id=\'' . json_encode($row->id) . '\'>Cancel</button> ';
                                }
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'is_approved', 'loan_status', 'is_cash_issue'])
                    ->make(true);
            }
            return view('pawning::loan.cancel_list');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pawning::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LoanApprovalRequest $request)
    {
        try {
            $approve = PawningLoan::find($request->loan_id);
            $approve->loan_status = 6;
            $approve->is_cash_issue = 0;
            $approve->cancel_request_user = auth()->user()->id;
            $approve->cancel_request_reason = $request->comment;
            $approve->update();
            if ($approve) {
                return response()->json(['message' => 'success', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('pawning::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('pawning::edit');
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
    public function cancel_approve(LoanApprovalRequest $request)
    {
        try {
            $approve = PawningLoan::find($request->loan_id);
            $approve->loan_status = 2;
            $approve->is_cash_issue = 0;
            $approve->canceled_user = auth()->user()->id;
            $approve->cancel_reason = $request->comment;
            $approve->update();
            if ($approve) {
                return response()->json(['message' => 'success', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
