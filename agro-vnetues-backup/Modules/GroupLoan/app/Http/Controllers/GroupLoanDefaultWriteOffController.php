<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\app\Http\Requests\GroupLoanDefaultWriteOffApprovalRequest;
use Modules\GroupLoan\app\Http\Requests\GroupLoanDefaultWriteOffRequest;
use Modules\GroupLoan\app\Models\GroupLoanDefaultWriteOff;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanPayment;
use Modules\GroupLoan\app\Models\PaidCapitalInterest;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;
use Yajra\DataTables\DataTables;

class GroupLoanDefaultWriteOffController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:cashier-micro_loan-default_write_off-view', ['only' => ['index','show']]);
        $this->middleware('permission:cashier-micro_loan-default_write_off-create', ['only' => ['create','store']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = GroupLoanDefaultWriteOff::with('facility.customer', 'request_user');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility->facility_status == "activated" ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-warning">' . $data->status . '</span>';
                    })
                    ->addColumn('status', function ($data) {
                        return $data->status == "approved" ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-warning">' . $data->status . '</span>';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#approveModel" class="btn btn-success btn-sm btn-approve my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-task-line"></i></button> ';

                    })
                    ->rawColumns(['facility_status', 'status'])
                    ->make(true);
            }
            return view('grouploan::Default_Write_off.index');
        } catch (\Throwable $th) {
            //throw $th;
        }

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupLoanDefaultWriteOffRequest $request)
    {
        try {
            $input = $request->all();
            $facility = GroupLoanFacilityDetail::where('facility_code', $request->facility_code)->first();
            if ($facility) {
                $currentDate = Carbon::today()->format('Y-m-d');
                $input['facility_id'] = $facility->id;
                $input['date'] = $currentDate;
                $input['request_user'] = auth()->user()->id;
                $input['request_ip'] = $request->ip();
                $data = GroupLoanDefaultWriteOff::create($input);
                if ($data) {
                    return response()->json(['message' => 'success', 'status' => true], 200);
                } else {
                    return response()->json(['message' => 'server error', 'status' => false], 500);
                }
            }

        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);

        }
    }

    public function default_write_off_approval(Request $request){
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = GroupLoanDefaultWriteOff::with('facility.customer', 'request_user');
                }else{
                    $branch_customer_ids = Customer::where('branch_id', auth()->user()->branch_id)->pluck('id')->toArray();
                    $branch_facility_ids = GroupLoanFacilityDetail::whereIn('customer_id', $branch_customer_ids)->pluck('id')->toArray();
                    $data = GroupLoanDefaultWriteOff::with('facility.customer', 'request_user')->whereIn('facility_id', $branch_facility_ids);
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('status', function ($data) {
                        return $data->status == "approved" ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-warning">' . $data->status . '</span>';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if($data->status=='pending'){
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#approveModel" class="btn btn-success btn-sm btn-approve my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-task-line"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action','status'])
                    ->make(true);
            }
            return view('grouploan::Default_Write_off.default_write_off_approval');
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function default_write_off_approved(GroupLoanDefaultWriteOffApprovalRequest $request){
        try {
            $data = GroupLoanDefaultWriteOff::with('facility')->find($request->data_id);
            if ($data) {
                $input = $request->all();
                $input['approved_user_id'] = auth()->user()->id;
                $input['approved_ip'] = $request->ip();
                $input['status'] = 'approved';
                $data->update($input);

                $payments=GroupLoanPayment::create([
                    'facility_id'=> $data->facility_id,
                    'paid_amount' => $data->write_off_amount,
                    'transaction_category' =>'write-off',
                    'remark' =>$data->approved_remark,
                    'status'=>'confirm',
                    'payment_type' =>'cash',
                    'recipt_no' =>$this->getReceiptNumber(),
                    'created_by' =>auth()->user()->id,
                ]);

                if( $payments){
                    $get_latest =PaymentTransactionSummery::where('facility_id',$data->facility->id)->latest('id')->first();
                   $transaction= PaymentTransactionSummery::create([
                    'facility_code'=> $data->facility->facility_code,
                    'facility_id' => $data->facility->id,
                    'amount'=>$data->write_off_amount,
                    'credit' =>$data->write_off_amount,
                    'receipt_no' => $payments->recipt_no,
                    'transaction_category'=>'write-off',
                    'balance' =>$get_latest->balance - $data->write_off_amount,
                    'created_by' =>auth()->user()->id,
                    'remark' =>$data->approved_remark,
                    'date' =>now(),
                    'payment_type'=>'cash',
                    'default_amount'=>$data->write_off_amount,
                   ]);

                   if($transaction){
                    PaidCapitalInterest::create([
                        'facility_id' => $data->facility->id,
                        'paid_default' => $data->write_off_amount,
                        'receipt_no' => $payments->recipt_no,
                        'created_by' =>auth()->user()->id,
                    ]);
                    $facility=GroupLoanFacilityDetail::find($data->facility->id);
                    $facility->arrears_amount= $facility->arrears_amount-$data->write_off_amount;
                    $facility->default_arrears= $facility->default_arrears-$data->write_off_amount;
                    $facility->grace_period_arrears= $facility->grace_period_arrears-$data->write_off_amount;

                    $facility->update();
                   }
                   DB::commit();
                   return response()->json(['message' => 'Default Write-off Approval success', 'status' => true], 200);
                }
                else{
                    return response()->json(['message' => 'server error ', 'status' => false], 500);
                }

            }
        } catch (\Throwable $th) {
            dd($th);
            //throw $th;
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
    public function getReceiptNumber()
    {
        $data = GroupLoanPayment::latest('id')->first();
        if ($data != null) {
            $newId = str_pad($data->id + 1, 6, '0', STR_PAD_LEFT);
            $receiptNumber = 'MF/WR/' . $newId;
        } else {
            $receiptNumber = 'MF/WR/000001';
        }
        return $receiptNumber;
    }
}
