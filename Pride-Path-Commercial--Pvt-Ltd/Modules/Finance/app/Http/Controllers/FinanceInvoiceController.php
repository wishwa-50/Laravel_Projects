<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Http\Requests\InvoiceRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceCustomer;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceInvoice;
use Modules\Finance\app\Models\FinanceInvoiceDetail;
use Modules\Finance\app\Models\FinanceProduct;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\Finance\app\Traits\FinanceProductStockTrait;
use Yajra\DataTables\DataTables;

class FinanceInvoiceController extends Controller
{
    use FinanceGlTransactionTrait, FinanceProductStockTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-invoice-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-invoice-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-invoice-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-invoice-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-invoice-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-invoice-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceInvoice::with('details.item', 'customer');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('customer', function ($data) {
                        return $data->customer->name ?? '';
                    })
                    ->addColumn('gl_account', function ($data) {
                        return $data->customer->gl_account->name ?? '';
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
                    ->addColumn('paid_status', function ($data) {
                        if ($data->paid_status === 'paid') {
                            return '<span class="badge bg-success">Paid</span>';
                        } else if ($data->paid_amount > 0) {
                            return '<span class="badge bg-info">Partial Paid</span>';
                        } else {
                            return '<span class="badge bg-warning">Pending</span>';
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
                        if (auth()->user()->can('finance-finance-invoice-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-invoice-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-invoice-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.invoice.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-invoice-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-invoice-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        } else if ($data->approve_status === 1) {
                            if (auth()->user()->can('finance-finance-invoice-print')) {
                                $buttons .= ' <a href="' . route('finance.invoice.print', ['id' => $data['id']]) . '" target="_blank" class="btn btn-outline-primary btn-sm"><i class="ri-printer-fill"></i></a> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'paid_status', 'status'])
                    ->make(true);
            }
            $branches = Branch::all();
            $customers = FinanceCustomer::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            $items = FinanceProduct::whereHas('grns')->get();
            $invoice_no = FinanceInvoice::generateInvoiceNumber();
            return view('finance::invoice', compact('branches', 'customers', 'gls', 'items', 'invoice_no'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InvoiceRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {

            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;

            $invoice = new FinanceInvoice();
            $invoice->branch_id = $request->branch_id ?? Auth::user()->branch_id;
            $invoice->invoice_no = $request->invoice_no;
            $invoice->invoice_date = $request->invoice_date;
            $invoice->customer_id = $request->customer_id;
            $invoice->due_date = $request->due_date;
            $invoice->tax_rate = $request->tax_rate;
            $invoice->total_fee = $request->total_fee;
            $invoice->shipping_fee = $request->shipping_fee;
            $invoice->tax = $request->tax;
            $invoice->total_qty = 0;
            $invoice->total_amount = $request->total_amount;
            $invoice->tax_gl_id = $request->tax_gl_id;
            $invoice->shipping_gl_id = $request->shipping_gl_id;
            $invoice->ref_no = $ref_no;
            $invoice->created_by =  $request->created_by ?? Auth::user()->id;
            $invoice->save();

            $glArray = [];
            $total_qty = 0;
            if (!$request->item) {
                DB::rollBack();
                return response()->json(['message' => 'Please select at least one item', 'status' => false], 500);
            }
                
            foreach ($request->item as $key => $item) {
                $total_qty += $request->qty[$key];
                $invoice_detail = new FinanceInvoiceDetail();
                $invoice_detail->invoice_id = $invoice->id;
                $invoice_detail->item_id = $item;
                $invoice_detail->description = $request->description[$key];
                $invoice_detail->quantity = $request->qty[$key];
                $invoice_detail->unit_price = $request->gross_amount[$key] / $request->qty[$key];
                $invoice_detail->amount = $request->gross_amount[$key];
                $invoice_detail->tax_amount = $request->tax_amount[$key];
                $invoice_detail->save();

                $glArray[] = [
                    [
                        'gl_account_id' => $invoice_detail->item->inventory_gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->gross_amount[$key],
                    ],
                ];
            }

            $invoice->total_qty = $total_qty;
            $invoice->save();

            if ($request->tax_gl_id) {
                $glArray[] = [
                    [
                        'gl_account_id' => $request->tax_gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->tax,
                    ],

                ];
            }

            if ($request->shipping_gl_id) {
                $glArray[] = [
                    [
                        'gl_account_id' => $request->shipping_gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->shipping_fee,
                    ],
                ];
            }

            $glArray[] = [
                [
                    'gl_account_id' => $invoice->customer->gl_id,
                    'transaction_type' => 'DR',
                    'amount' => $request->total_amount,
                ],
            ];

            foreach ($glArray as $glGroup) {
                foreach ($glGroup as $gl) {
                    $gl_transaction = $this->storeGlTransaction(
                        $gl['gl_account_id'],
                        $invoice->branch_id,
                        $ref_no,
                        'Invoice to ' . $invoice->customer->name . ' - ' . $invoice->invoice_no,
                        $gl['transaction_type'],
                        'INV',
                        $gl['amount'],
                        ''
                    );

                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }

                    /* Start Inter Bank Transaction */
                    $from_branch = Auth::user()->branch_id;
                    $to_branch = $invoice->branch_id;
                    $description = 'Invoice to ' . $invoice->customer->name . ' - ' . $invoice->invoice_no;
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = $gl['transaction_type'];
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'INVIT', $gl['amount']);

                        if (!$interBranchGlTransaction['success']) {
                            return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        }
                    }
                    /* End Inter Bank Transaction */
                }
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Created Invoice', 'status' => true]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(FinanceInvoice $financeInvoice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FinanceInvoice $financeInvoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(InvoiceRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $invoice = FinanceInvoice::find($id);
            $invoice->update([
                'branch_id' => $request->branch_id,
                'invoice_date' => $request->invoice_date,
                'customer_id' => $request->customer_id,
                'due_date' => $request->due_date,
                'tax_rate' => $request->tax_rate,
                'total_fee' => $request->total_fee,
                'shipping_fee' => $request->shipping_fee,
                'tax' => $request->tax,
                'total_amount' => $request->total_amount,
                'tax_gl_id' => $request->tax_gl_id,
                'shipping_gl_id' => $request->shipping_gl_id,
                'updated_date' => now(),
                'updated_by' => Auth::user()->id,
            ]);

            if (!$request->item){
                DB::rollBack();
                return response()->json(['message' => 'Item is required', 'status' => false], 500);
            }

            $invoice_detail = FinanceInvoiceDetail::where('invoice_id', $invoice->id)->delete();

            $gl_transaction = $this->deleteGlTransaction($invoice->ref_no);
            if (!$gl_transaction['success']) {
                DB::rollBack();
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $glArray = [];
            $total_qty = 0;
            foreach ($request->item as $key => $item) {
                $total_qty += $request->qty[$key];
                $invoice_detail = new FinanceInvoiceDetail();
                $invoice_detail->invoice_id = $invoice->id;
                $invoice_detail->item_id = $item;
                $invoice_detail->description = $request->description[$key];
                $invoice_detail->quantity = $request->qty[$key];
                $invoice_detail->unit_price = $request->gross_amount[$key] / $request->qty[$key];
                $invoice_detail->amount = $request->gross_amount[$key];
                $invoice_detail->tax_amount = $request->tax_amount[$key];
                $invoice_detail->save();

                $glArray[] = [
                    [
                        'gl_account_id' => $invoice_detail->item->inventory_gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->gross_amount[$key],
                    ],
                ];
            }

            $invoice->update([
                'total_qty' => $total_qty,
            ]);

            if ($request->tax_gl_id) {
                $glArray[] = [
                    [
                        'gl_account_id' => $request->tax_gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->tax,
                    ],

                ];
            }

            if ($request->shipping_gl_id) {
                $glArray[] = [
                    [
                        'gl_account_id' => $request->shipping_gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->shipping_fee,
                    ],
                ];
            }

            $glArray[] = [
                [
                    'gl_account_id' => $invoice->customer->gl_id,
                    'transaction_type' => 'DR',
                    'amount' => $request->total_amount,
                ],
            ];

            foreach ($glArray as $glGroup) {
                foreach ($glGroup as $gl) {
                    $gl_transaction = $this->storeGlTransaction(
                        $gl['gl_account_id'],
                        $invoice->branch_id,
                        $invoice->ref_no,
                        'Invoice to ' . $invoice->customer->name . ' - ' . $invoice->invoice_no,
                        $gl['transaction_type'],
                        'INV',
                        $gl['amount'],
                        ''
                    );

                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }

                    /* Start Inter Bank Transaction */
                    $from_branch = Auth::user()->branch_id;
                    $to_branch = $invoice->branch_id;
                    $description = 'Invoice to ' . $invoice->customer->name . ' - ' . $invoice->invoice_no;
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = $gl['transaction_type'];
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $invoice->ref_no, $description, 'INVIT', $gl['amount']);

                        if (!$interBranchGlTransaction['success']) {
                            return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        }
                    }
                    /* End Inter Bank Transaction */
                }
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Updated Invoice', 'status' => true]);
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
        DB::beginTransaction();
        try {
            $invoice = FinanceInvoice::find($id);
            $invoice->deleted_by = Auth::user()->id;
            $invoice->save();

            FinanceInvoiceDetail::where('invoice_id', $id)->delete();

            $invoice->delete();

            $this->deleteGlTransaction($invoice->ref_no);

            if ($invoice) {
                DB::commit();
                return response()->json(['message' => 'Successfully Deleted Invoice', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $invoice = FinanceInvoice::find($id);
            $invoice->approve_status = 1;
            $invoice->approve_comment = $request->reason;
            $invoice->approved_by = Auth::user()->id;
            $invoice->approved_at = now();
            $invoice->save();

            $this->approveOrRejectGlTransaction($invoice->ref_no, 1);

            foreach ($invoice->details as $key => $item) {
                $product_stock = $this->ProductStock(
                    $item->item->inventory_gl_id,
                    $invoice->branch_id,
                    null,
                    $item->item_id,
                    $item->quantity,
                    'remove',
                    5,
                    $invoice->id
                );

                if ($product_stock !== true) {
                    DB::rollBack();
                    return response()->json(['message' => $product_stock, 'status' => false], 500);
                }
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Approved Invoice', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $invoice = FinanceInvoice::find($id);
            $invoice->approve_status = 0;
            $invoice->reject_comment = $request->reason;
            $invoice->rejected_by = Auth::user()->id;
            $invoice->rejected_at = now();
            $invoice->save();

            $this->approveOrRejectGlTransaction($invoice->ref_no, 0);

            DB::commit();
            return response()->json(['message' => 'Successfully Rejected Invoice', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getItems(Request $request)
    {
        try {
            return FinanceProduct::whereHas('stocks', function ($query) use ($request) {
                $query->where('branch_id', $request->branch_id);
            })->get()->map(function ($product) use ($request) {
                $product->setAttribute('available_qty', $product->getRemainingQtyAttribute($request->branch_id));
                return $product;
            });
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function printInvoice($id)
    {
        try {
            $invoice = FinanceInvoice::find($id);
            $invoice->load('customer', 'branch', 'details.item.gl_account');
            $pdf = PDF::loadView('finance.invoice.print', compact('invoice'));
            return $pdf->stream('invoice.pdf');
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
