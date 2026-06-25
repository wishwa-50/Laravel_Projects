<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Http\Requests\CustomerRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceCustomer;
use Modules\Finance\app\Models\FinanceInvoice;
use Modules\Finance\app\Traits\FinanceGLMappingTrait;
use Yajra\DataTables\DataTables;

class FinanceCustomerController extends Controller
{
    use FinanceGLMappingTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-customer-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-customer-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-customer-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-customer-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceCustomer::with('gl_account');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('type', function ($model) {
                        if ($model->type == 1) {
                            return 'Trade customer';
                        } elseif ($model->type == 2) {
                            return 'Contractors';
                        } else {
                            return 'Others';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-customer-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if (auth()->user()->can('finance-finance-customer-edit')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                        }
                        if (auth()->user()->can('finance-finance-customer-delete')) {
                            $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.customer.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $gls = $this->getGlMapping('customer', 'customerGls');
            return view('finance::customer', compact('gls'));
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
    public function store(CustomerRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $customer = new FinanceCustomer();
            $customer->name = $request->name;
            $customer->type = $request->type;
            $customer->address = $request->address;
            $customer->gl_id = $request->gl_id;
            $customer->branch_id = Auth::user()->branch_id;
            $customer->contact_no = $request->contact_no;
            $customer->e_mail = $request->e_mail;
            $customer->created_by = Auth::user()->id;
            $customer->save();
            DB::commit();
            return response()->json(['message' => 'Successfully Created Customers', 'status' => true]);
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
    public function update(CustomerRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $customer = FinanceCustomer::find($id);
            $customer->update([
                'name' => $request->name,
                'type' => $request->type,
                'address' => $request->address,
                'gl_id' => $request->gl_id,
                'contact_no' => $request->contact_no,
                'e_mail' => $request->e_mail,
                'updated_by' => Auth::user()->id,
            ]);
            DB::commit();
            return response()->json(['message' => 'Successfully Updated Customers', 'status' => true]);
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
            $customer = FinanceCustomer::find($id);
            $customer->deleted_by = Auth::user()->id;
            $customer->save();
            $customer->delete();
            if ($customer) {
                return response()->json(['message' => 'Successfully Deleted Customers', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getGlAccount($id)
    {
        return FinanceCustomer::findOrFail($id)->gl_account;
    }

    public function getOutstandingInvoice(Request $request)
    {
        $outstandingInvoices = FinanceInvoice::where('customer_id', $request->customer_id)
            ->when($request->branch_id, function ($query) use ($request) {
                $query->where('branch_id', $request->branch_id);
            })
            ->where('paid_status', 'pending')
            ->where('approve_status', 1)
            ->get();

        return $outstandingInvoices;
    }
}
