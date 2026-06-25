<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Customer\app\Models\Customer;
use Modules\Leasings\app\Http\Requests\LeasingChequeDefineRequest;
use Modules\Leasings\app\Models\LeasingChequeDefine;
use Modules\Leasings\app\Models\LeasingChequeDefineHasPayee;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Yajra\DataTables\Facades\DataTables;
use function Symfony\Component\String\b;

class LeasingChequeDefineController extends Controller
{
    use CommonCRUDTrait;

    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:leasing-application-cheque_define-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:leasing-application-cheque_define-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:leasing-application-cheque_define-update', ['only' => ['edit', 'update']]);
    }

    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingChequeDefine::with('facility', 'customer', 'hasPayees', 'hasPayees.bank');
                } else {
                    $data = LeasingChequeDefine::with('facility', 'customer', 'hasPayees', 'hasPayees.bank')
                        ->whereHas('customer', function ($data) {
                            $data->whereIn('branch_id', [auth()->user()->branch_id]);
                        });
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function ($data) {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('details_control', '-')
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-application-cheque_define-update')) {
                            $buttons .= ' <button class="btn btn-warning btn-sm btnEdit" data-id="' . $data->id . '"><i class="ri ri-edit-2-fill"></i></button>';
                        }
                        //                        if (auth()->user()->can('delete-user')) {
                        // $buttons .= ' <button class="btn btn-danger  btn-sm">Delete</button>';
                        //                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'details_control'])
                    ->make(true);
            }
            return view('leasings::ChequeDefine.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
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
    public function store(LeasingChequeDefineRequest $request)
    {
        try {
            DB::beginTransaction();
            $customerId = Customer::with('title')->where('code', $request->customer_code)->pluck('id')->first();
            $facility = LeasingFacilityDetail::where('customer_id', $customerId)->first();

            $request->merge([
                'facility_id' => $facility->id,
                'customer_id' => $customerId
            ]);
            $chequeDefine = $this->commonCreate($request->all(), LeasingChequeDefine::class);
            $previousBalanceAmount = 0;
            foreach ($request['payee_name'] as $index => $payeeName) {
                if (!empty($payeeName) &&
                    !empty($request['nic_br_no'][$index]) &&
                    !empty($request['instruction'][$index]) &&
                    !empty($request['payment_amount'][$index]) &&
                    !empty($request['bank_id'][$index]) &&
                    !empty($request['bank_account_no'][$index]) &&
                    !empty($request['total_amount'][$index]) &&
                    !empty($request['balance_amount'][$index])) {

                    $payee = new LeasingChequeDefineHasPayee();
                    $payee->cheque_defines_id = $chequeDefine->id;
                    $payee->payee_name = $payeeName;
                    $payee->nic_br_no = $request['nic_br_no'][$index];
                    $payee->instruction = $request['instruction'][$index];
                    $payee->payment_amount = $request['payment_amount'][$index];
                    $payee->bank_id = $request['bank_id'][$index];
                    if ($index == 0) {
                        $payee->total_amount = $facility->final_facility_amount;
                        $payee->balance_amount = $facility->final_facility_amount - $request['payment_amount'][$index];
                        $previousBalanceAmount = $facility->final_facility_amount - $request['payment_amount'][$index];
                    } else {
                        $payee->total_amount = $previousBalanceAmount;
                        $payee->balance_amount = $previousBalanceAmount - $request['payment_amount'][$index];
                        $previousBalanceAmount = $previousBalanceAmount - $request['payment_amount'][$index];
                    }
                    $payee->account_number = $request['bank_account_no'][$index];
                    $payee->save();
                }
            }
            $facility->cheque_define_status = 'created';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            if ($chequeDefine) {
                DB::commit();
                return response()->json(['message' => 'Cheque Define Created Successfully', 'status' => true], 200);
            } else {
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
        return view('leasings::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = LeasingChequeDefine::with('facility', 'customer', 'customer.title', 'hasPayees', 'hasPayees.bank')->findOrFail($id);
        return $data;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LeasingChequeDefineRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            $customerId = Customer::with('title')->where('code', $request->customer_code)->pluck('id')->first();
            $facility = LeasingFacilityDetail::where('customer_id', $customerId)->first();
            $request->merge([
                'facility_id' => $facility->id,
                'customer_id' => $customerId
            ]);
            $chequeDefine = $this->commonUpdate($id, $request->all(), LeasingChequeDefine::class);
            $chequeDefine->hasPayees()->delete();

            $previousBalanceAmount = 0;
            foreach ($request['payee_name'] as $index => $payeeName) {
                if (!empty($payeeName) &&
                    !empty($request['nic_br_no'][$index]) &&
                    !empty($request['instruction'][$index]) &&
                    !empty($request['payment_amount'][$index]) &&
                    !empty($request['bank_id'][$index]) &&
                    !empty($request['bank_account_no'][$index]) &&
                    !empty($request['total_amount'][$index]) &&
                    !empty($request['balance_amount'][$index])) {
                    $payee = new LeasingChequeDefineHasPayee();
                    $payee->cheque_defines_id = $chequeDefine->id;
                    $payee->payee_name = $payeeName;
                    $payee->nic_br_no = $request['nic_br_no'][$index];
                    $payee->instruction = $request['instruction'][$index];
                    $payee->payment_amount = $request['payment_amount'][$index];
                    $payee->bank_id = $request['bank_id'][$index];

                    if ($index == 0) {
                        $payee->total_amount = $facility->final_facility_amount;
                        $payee->balance_amount = $facility->final_facility_amount - $request['payment_amount'][$index];
                        $previousBalanceAmount = $facility->final_facility_amount - $request['payment_amount'][$index];
                    } else {
                        $payee->total_amount = $previousBalanceAmount;
                        $payee->balance_amount = $previousBalanceAmount - $request['payment_amount'][$index];
                        $previousBalanceAmount = $previousBalanceAmount - $request['payment_amount'][$index];
                    }
                    $payee->account_number = $request['bank_account_no'][$index];
                    $payee->save();
                }
            }
            DB::commit();
            if ($chequeDefine) {
                return response()->json(['message' => 'Cheque Define Updated Successfully', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public
    function getCustomer(Request $request)
    {
        $customer = Customer::with('title')->where('code', $request->code)->first();

        if (!$customer) {
            return response()->json(['error' => 'Customer not found'], 500);
        }

        $facility = LeasingFacilityDetail::where('customer_id', $customer->id)->first();

        return response()->json([
            'customer' => $customer,
            'facility' => $facility
        ]);
    }

    public
    function getBanks()
    {
        return Bank::all();
    }
}
