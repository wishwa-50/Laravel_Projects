<?php

namespace Modules\Pawning\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Pawning\app\Http\Requests\LoanApprovalRequest;
use Modules\Pawning\app\Models\LoanChargesHasTransaction;
use Modules\Pawning\app\Models\PawningLoan;
use Modules\Pawning\app\Models\PawningLoanCharges;
use Yajra\DataTables\DataTables;

class LoanApprovalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $param = $request->param;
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
                )->where('loan_status','0');
                if ($param == "1") {
                    $query->where('loan_amount', '>', 0)
                        ->where('loan_amount', '<=', 499999);
                } elseif ($param == "2") {
                    $query->where('loan_amount', '>=', 500000);
                }
                $query->latest('id');
                if ($request->has('search') && !empty($request->input('search')['value'])) {
                    $searchValue = $request->input('search')['value'];

                    $query->when($searchValue, function ($subquery) use ($searchValue) {
                        $subquery->orWhereHas('customer', function ($query) use ($searchValue) {
                            $query->where('name_with_initial', 'like', '%' . $searchValue . '%');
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
                        static $id=1;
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
                        // if (auth()->user()->can('create-user')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanContentModal" class="btn btn-info btn-sm btn-show mt-1" data-data=\'' . json_encode($row) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                         
                        // }
                        // if (auth()->user()->can('edit-user')) {
                            if ($row->is_approved == 0 && $row->loan_status == 0) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanApproveModal" class="btn btn-success btn-sm btn-approve my-1" data-id=\'' . json_encode($row->id) . '\'>Approve</button> ';
                            // }
                        }
                        // if (auth()->user()->can('delete-user')) {
                            if ($row->loan_status == 0 && $row->is_approved == 0) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanApproveRejectModal" class="btn btn-danger btn-sm btn-reject my-1" data-id=\'' . json_encode($row->id) . '\'>Reject</button> ';
                            }
                        // }
                        // if (auth()->user()->can('create-user')) {
                            if ($row->is_approved == 1 && $row->loan_status == 1) {
                                $buttons .= '<a href="/print/create/' . $row['id'] . '" target="_blank" class="btn btn-success btn-sm my-1">Print</a>';
                            }
                        // }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'is_approved', 'loan_status', 'is_cash_issue'])
                    ->make(true);
            }
            return view('pawning::loan.approval', [
                'param' => $param
            ]);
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
        DB::beginTransaction();
        try {
            $facility = PawningLoan::with('period_name')->find($request->loan_id);
            $facility->approved_user_id = auth()->user()->id;
            $facility->approved_user_remark = $request->comment;
            $facility->is_approved = 1;
            $facility->approved_date = now();
            // $facility->is_cash_issue = 1;
            $facility->loan_status = 1;
            // $facility->cash_issue_date = now();
            $facility->maturity_date = now()->addMonths($facility->period_name->period);
            $facility->due_date = now()->addMonths($facility->period_name->period);
            $facility->update();
           
            if($facility){
                //create loan charges transactions
                $loan_charges = $facility->product->charges;
                foreach($loan_charges as $charge){
                    
                    $amount = $charge->amount;  
                    if($charge->value_type == 'rate'){
                        $amount = ($facility->loan_amount * $charge->amount) / 100;
                    }
                    PawningLoanCharges::updateOrCreate([
                        'facility_id' => $facility->id,
                    ],[
                        'facility_id' => $facility->id,
                        'charge_id' => $charge->charge_id,
                        'charges_type' => $charge->charge->loan_charge,
                        'amount' => $amount,
                        'status' => 'pending',
                        'created_by' => auth()->user()->id,

                    ]);
                }
            }
            DB::commit();
            return response()->json(['message' => 'success', 'status' => true], 200);
        } catch (\Throwable $th) {
            DB::rollBack(); 
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function loans_approval_reject(LoanApprovalRequest $request)
    {
        try {
            $approve = PawningLoan::find($request->loan_id);
            $approve->loan_status = 5;
            $approve->is_cash_issue = 0;
            $approve->reject_user_id = auth()->user()->id;
            $approve->reject_user_remark = $request->comment;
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
