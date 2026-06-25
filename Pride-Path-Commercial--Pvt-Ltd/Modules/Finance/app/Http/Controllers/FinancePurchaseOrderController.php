<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Http\Requests\PurchaseOrderRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceProduct;
use Modules\Finance\app\Models\FinancePurchaseOrderDetail;
use Modules\Finance\app\Models\FinancePurchaseOrderHeader;
use Modules\Finance\app\Models\FinanceShippingMethod;
use Modules\Finance\app\Models\FinanceSupplier;
use Modules\Finance\app\Models\FinanceTermsOfPayment;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use stdClass;
use Yajra\DataTables\DataTables;

class FinancePurchaseOrderController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-purchase_order-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-purchase_order-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-purchase_order-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-purchase_order-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-purchase_order-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-purchase_order-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinancePurchaseOrderHeader::with('purchase_order_detail', 'supplier', 'gl_account', 'purchase_order_detail.item');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function ($data) {
                        return $data->branch->name ?? '';
                    })
                    ->addColumn('supplier', function ($data) {
                        return $data->supplier->name ?? '';
                    })
                    ->addColumn('gl_account', function ($data) {
                        return $data->gl_account->name ?? '';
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
                        if (auth()->user()->can('finance-finance-purchase_order-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-purchase_order-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-purchase_order-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.purchase_order.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-purchase_order-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-purchase_order-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        } else if ($data->approve_status === 1) {
                            if (auth()->user()->can('finance-finance-purchase_order-print')) {
                                $buttons .= ' <a href="' . route('finance.purchase_order.print', ['id' => $data['id']]) . '" target="_blank" class="btn btn-outline-primary btn-sm"><i class="ri-printer-fill"></i></a> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $branches = Branch::all();
            $suppliers = FinanceSupplier::where('type', 1)->get();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            $items = FinanceProduct::all();
            $po_no = FinancePurchaseOrderHeader::poNumberGenerate();
            $shipping_methods = FinanceShippingMethod::all();
            $terms_of_payments = FinanceTermsOfPayment::all();
            return view('finance::purchase_order', compact('branches', 'suppliers', 'gls', 'items', 'po_no', 'shipping_methods', 'terms_of_payments'));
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
    public function store(PurchaseOrderRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {

            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;

            $purchase_order_header = new FinancePurchaseOrderHeader();
            $purchase_order_header->branch_id = $request->branch_id ?? Auth::user()->branch_id;
            $purchase_order_header->po_no = $request->po_no;
            $purchase_order_header->po_date = $request->po_date;
            $purchase_order_header->supplier_id = $request->supplier_id;
            $purchase_order_header->gl_id = $request->gl_id;
            $purchase_order_header->delivery_address = $request->delivery_address;
            $purchase_order_header->delivery_date = $request->delivery_date;
            $purchase_order_header->terms_of_payment_id = $request->terms_of_payment_id;
            $purchase_order_header->currency = $request->currency;
            $purchase_order_header->shipping_method_id = $request->shipping_method_id;
            $purchase_order_header->tax_rate = $request->tax_rate;
            $purchase_order_header->total_cost = $request->total_cost;
            $purchase_order_header->shipping_cost = $request->shipping_cost;
            $purchase_order_header->shipping_cost_blns = $request->shipping_cost;
            $purchase_order_header->tax = $request->tax;
            $purchase_order_header->total_qty = 0;
            $purchase_order_header->total_amount = $request->total_amount;
            $purchase_order_header->ref_no = $ref_no;
            $purchase_order_header->created_by =  $request->created_by ?? Auth::user()->id;
            $purchase_order_header->created_date = $request->created_date ?? now();
            $purchase_order_header->save();

            $total_qty = 0;
            foreach ($request->item as $key => $item) {
                $total_qty += $request->qty[$key];
                $purchase_order_detail = new FinancePurchaseOrderDetail();
                $purchase_order_detail->purchase_order_id = $purchase_order_header->id;
                $purchase_order_detail->item_id = $item;
                $purchase_order_detail->description = $request->description[$key];
                $purchase_order_detail->qty = $request->qty[$key];
                $purchase_order_detail->grn_blns = $request->qty[$key];
                $purchase_order_detail->unit_price = $request->amount[$key];
                $purchase_order_detail->amount = $request->gross_amount[$key];
                $purchase_order_detail->tax_amount = $request->tax_amount[$key];
                $purchase_order_detail->save();
            }

            $purchase_order_header->total_qty = $total_qty;
            $purchase_order_header->save();

            DB::commit();
            return response()->json(['message' => 'Successfully Created Purchase Orders', 'status' => true]);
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
    public function update(PurchaseOrderRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $purchase_order_header = FinancePurchaseOrderHeader::find($id);
            $purchase_order_header->update([
                'branch_id' => $request->branch_id ?? Auth::user()->branch_id,
                'po_date' => $request->po_date,
                'supplier_id' => $request->supplier_id,
                'gl_id' => $request->gl_id,
                'delivery_address' => $request->delivery_address,
                'delivery_date' => $request->delivery_date,
                'terms_of_payment_id' => $request->terms_of_payment_id,
                'currency' => $request->currency,
                'shipping_method_id' => $request->shipping_method_id,
                'tax_rate' => $request->tax_rate,
                'total_cost' => $request->total_cost,
                'shipping_cost' => $request->shipping_cost,
                'shipping_cost_blns' => $request->shipping_cost,
                'tax' => $request->tax,
                'total_amount' => $request->total_amount,
                'updated_date' => now(),
                'updated_by' => Auth::user()->id,
            ]);

            $purchase_order_detail = FinancePurchaseOrderDetail::where('purchase_order_id', $purchase_order_header->id)->delete();

            $total_qty = 0;
            foreach ($request->item as $key => $item) {
                $total_qty += $request->qty[$key];
                $purchase_order_detail = new FinancePurchaseOrderDetail();
                $purchase_order_detail->purchase_order_id = $purchase_order_header->id;
                $purchase_order_detail->item_id = $item;
                $purchase_order_detail->description = $request->description[$key];
                $purchase_order_detail->qty = $request->qty[$key];
                $purchase_order_detail->grn_blns = $request->qty[$key];
                $purchase_order_detail->unit_price = $request->amount[$key];
                $purchase_order_detail->amount = $request->gross_amount[$key];
                $purchase_order_detail->tax_amount = $request->tax_amount[$key];
                $purchase_order_detail->save();
            }

            $purchase_order_header->update([
                'total_qty' => $total_qty,
            ]);

            DB::commit();
            return response()->json(['message' => 'Successfully Updated Purchase Order', 'status' => true]);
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
            $purchase_order_header = FinancePurchaseOrderHeader::find($id);
            $purchase_order_header->deleted_by = Auth::user()->id;
            $purchase_order_header->save();

            FinancePurchaseOrderDetail::where('purchase_order_id', $id)->delete();

            $purchase_order_header->delete();

            $this->deleteGlTransaction($purchase_order_header->ref_no);

            if ($purchase_order_header) {
                return response()->json(['message' => 'Successfully Deleted Purchase Order', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $purchase_order_header = FinancePurchaseOrderHeader::find($id);
            $purchase_order_header->approve_status = 1;
            $purchase_order_header->approve_comment = $request->reason;
            $purchase_order_header->approved_by = Auth::user()->id;
            $purchase_order_header->approved_date = now();
            $purchase_order_header->save();

            $this->approveOrRejectGlTransaction($purchase_order_header->ref_no, 1);

            DB::commit();
            return response()->json(['message' => 'Successfully Approved Purchase Order', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject(Request $request, $id)
    {
        try {
            $purchase_order_header = FinancePurchaseOrderHeader::find($id);
            $purchase_order_header->approve_status = 0;
            $purchase_order_header->reject_comment = $request->reason;
            $purchase_order_header->rejected_by = Auth::user()->id;
            $purchase_order_header->rejected_date = now();
            $purchase_order_header->save();

            $this->approveOrRejectGlTransaction($purchase_order_header->ref_no, 0);

            return response()->json(['message' => 'Successfully Rejected Purchase Order', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getPoItems($id)
    {
        return FinancePurchaseOrderHeader::with('purchase_order_detail')->whereHas('purchase_order_detail', function($q) {
            $q->where('grn_blns', '>', 0);
        })->find($id);
    }

    public function getPos($id)
    {
        return FinancePurchaseOrderHeader::where([['supplier_id', $id], ['approve_status', 1]])
            ->whereHas('purchase_order_detail', function($q) {
                $q->where('grn_blns', '>', 0);
            })
            ->where('grn_completed', 0)
            ->get();
    }

    public function print($id)
    {
        $po = FinancePurchaseOrderHeader::with('supplier', 'purchase_order_detail.item')->find($id);
        $data = [];

        if ($po) {
            $total = $po->total_amount ?? 0;
            $payee = $po->supplier->name;
            $address = $po->supplier->address;
            $contact_no = $po->supplier->contact_no;
            $branch = '';
            $po_method = '';
            $details = [];
            foreach ($po->purchase_order_detail as $key => $value) {
                $details[] = [
                    'item' => $value->item->product_name,
                    'part_no' => '-',
                    'brand' => '-',
                    'qty' => $value->qty,
                    'unit' => $value->item->unit_type,
                    'unit_price' => $value->unit_price,
                    'amount' => $value->amount,
                ];
            }

            $data = [
                'payee' => $payee,
                'address' => $address,
                'contact' => $contact_no,
                'date' => $po->po_date,
                'job_no' => '',
                'po_no' => $po->po_no,
                'delivery_date' => $po->delivery_date,
                'bank_name' => '',
                'bank_account_no' => '',
                'bank_account_name' => '',
                'branch' => $branch,
                'po_method' => $po_method,
                'quatation_no' => '',
                'ac_code' => '',
                'description' => '',
                'details' => $details,
                'shipping_cost' => $po->shipping_cost,
                'tax' => $po->tax,
                'total' => $total,
                'total_decimal' => '00',
                'grandTotal' => $po->total_amount,
                'amountInWords' => '',
                'ref_no' => $po->ref_no,
                'debitarray' => [],
                'creditarray' => [],
                'if_copy' => false,
                'name' => '',
                'nic_no' => '199900000000',
                'reference' => '',
            ];
        }
        // dd($data);
        return view('finance::print_po', compact('data'));
    }
}
