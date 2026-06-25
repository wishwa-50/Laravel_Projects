<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\CashierHasUser;
use Modules\Admin\app\Models\CashRegister;
use Modules\Customer\app\Models\Customer;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\GroupLoan\app\Http\Requests\SavingAccountApproveRequest;
use Modules\GroupLoan\app\Http\Requests\SavingAccountRequest;
use Modules\GroupLoan\app\Models\SavingAccount;
use Modules\GroupLoan\app\Models\SavingAccountTransaction;
use Modules\GroupLoan\app\Models\SavingProduct;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use setasign\Fpdi\Fpdi;
use TCPDF;

class SavingAccountController extends Controller
{
    use FinanceGlTransactionTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:micro_loan-saving-saving_account-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:micro_loan-saving-saving_account-view|micro_loan-saving-saving_account-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:micro_loan-saving-saving_account-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:micro_loan-saving-saving_account-reject', ['only' => ['reject']]);
        $this->middleware('permission:micro_loan-saving-saving_account-close', ['only' => ['close']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = SavingAccount::with('created_by', 'approved_user', 'product', 'customer', 'branch')
                    ->latest();
                if (!\auth()->user()->hasRole('super_admin')) {
                    $data->where('branch_id', auth()->user()->branch_id);
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('status', function ($data) {
                        $badge = 'bg-secondary';
                        $status = $data->status;
                        switch ($status) {
                            case 'pending':
                                $badge = 'bg-warning';
                                break;
                            case 'active':
                                $badge = 'bg-success';
                                break;
                            case 'inactive':
                                $badge = 'bg-danger';
                                break;
                            case 'rejected':
                                $badge = 'bg-danger';
                                break;
                            case 'closed':
                                $badge = 'bg-danger';
                                break;
                            case 'deleted':
                                $badge = 'bg-danger';
                                break;
                            default:
                                $badge = 'bg-secondary';
                        }
                        return '<span class="badge ' . $badge . '" style="text-transform: capitalize;">' . $data->status . '</span>';
                    })
                    ->addColumn('approved_by', function ($data) {
                        return $data->approved_user ? $data->approved_user->name : '-';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if ($data->status != "active" && $data->status != "closed" && auth()->user()->can('micro_loan-saving-saving_account-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btnEdit " data-data=\'' . json_encode($data) . '\'><i title="Edit" class="ri ri-edit-fill"></i></button> ';
                        }
                        if (auth()->user()->can('micro_loan-saving-saving_account-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btnView" data-data=\'' . json_encode($data) . '\'><i title="View" class="ri ri-file-list-fill"></i></button> ';
                        }
                        if ($data->status != "closed" && auth()->user()->can('micro_loan-saving-saving_account-close')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#closeModel" class="btn btn-danger btn-sm btnClose" data-id=\'' . json_encode($data->id) . '\'><i title="Close" class="ri-mail-close-fill"></i></button>';
                        }
                        if ($data->status != "active" && $data->status != "closed" && auth()->user()->can('micro_loan-saving-saving_account-approve')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#productApprovalModal" class="btn btn-success btn-sm btn-approve my-1" data-id=\'' . json_encode($data->id) . '\'><i title="Approve" class="ri-check-line"></i></button> ';
                        }
                        if ($data->status != "closed" && $data->status != "active" && auth()->user()->can('micro_loan-saving-saving_account-reject')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#productCancelModal" class="btn btn-danger btn-sm btn-reject my-1" data-id=\'' . json_encode($data->id) . '\'><i title="Reject" class="ri-close-line"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }
            return view('grouploan::SavingAccount.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(SavingAccountRequest $request)
    {
        try {
            DB::beginTransaction();
            $input = $request->all();
            $product = SavingProduct::find($request->product_id);
            $gl_id = $product->glAccounts()
                ->whereHas('entry_posting', function ($q) {
                    $q->where('name', 'Savings (Curr Liabilities)');
                })
                ->first()?->gl_id;
            $input['gl_id'] = $gl_id;
            $input['branch_id'] = auth()->user()->branch_id;
            $input['created_by'] = auth()->user()->id;
            $input['account_number'] = $this->gen_account_no(auth()->user()->branch_id, $request->product_id);
            $input['account_type'] = 'regular';
            $input['interest_rate'] = $product->interest;
            $account = SavingAccount::create($input);
            DB::commit();
            if ($account) {
                return response()->json(['message' => 'Account Created Successfully', 'status' => true], 200);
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
    public function update(SavingAccountRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            $account = SavingAccount::find($id);
            $gl_id = $account->product->glAccounts()
                ->whereHas('entry_posting', function ($q) {
                    $q->where('name', 'Savings (Curr Liabilities)');
                })
                ->first()?->gl_id;
            $input = $request->all();
            $input['gl_id'] = $gl_id;
            $input['branch_id'] = auth()->user()->branch_id;
            $input['updated_by'] = auth()->user()->id;
            $input['account_type'] = 'regular';
            $account->update($input);
            DB::commit();
            if ($account) {
                return response()->json(['message' => 'Account Created Successfully', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function gen_account_no($branche_id, $product_id)
    {
        try {
            $product = SavingProduct::find($product_id);
            $branch = Branch::find($branche_id);
            $saving_account = SavingAccount::withTrashed()
                ->where('branch_id', $branche_id)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if ($saving_account) {
                $lastReceiptId = (int) str_replace('SHC/' . $product->code . '/' . $branch->code . '/', '', $saving_account->account_number);
                $newId = str_pad($lastReceiptId + 1, 6, '0', STR_PAD_LEFT);
            } else {
                $newId = '000001';
            }

            $account_number = 'SHC/' . $product->code . '/' . $branch->code . '/' . $newId;

            // Before inserting, ensure uniqueness
            while (SavingAccount::where('account_number', $account_number)->exists()) {
                $newId = str_pad((int) $newId + 1, 6, '0', STR_PAD_LEFT);
                $account_number = 'SHC/' . $product->code . '/' . $branch->code . '/' . $newId;
            }
            return $account_number;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getCustomerById($id)
    {
        $customer = Customer::find($id);
        return response()->json($customer);
    }

    public function approve(SavingAccountApproveRequest $request)
    {
        try {
            DB::beginTransaction();
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            $input = $request->all();
            $input['approved_by'] = auth()->user()->id;
            $input['status'] = 'active';
            //$account = SavingAccount::find($request->approved_account_id);
            $account = SavingAccount::with(['created_by', 'approved_user', 'product', 'customer', 'branch'])
                        ->where('id', $request->approved_account_id)
                        ->first();

            $account->update($input);
            $cash_register = CashRegister::where('user_id', $request->user_id)->where('status', '1')->latest('id')->first();
            if ($account) {
                SavingAccountTransaction::create([
                    'account_id' => $account->id,
                    'date' => now(),
                    'type' => 'CR',
                    'credit' => $account->initial_deposit_amount,
                    'description' => 'Initial Deposit',
                    'amount' => $account->initial_deposit_amount,
                    'balance' => $account->initial_deposit_amount,
                    'ref_no' => $ref_no,
                    'cash_register_id' => $cash_register ? $cash_register->id : null,
                ]);
                /* ** gl transaction ** */
                $debit_entry = null;
                $dr_gl_id = $cash_register->cashier->gl_id;
                $credit_entry = 'Savings (Curr Liabilities)';

                $model = 'Modules\GroupLoan\app\Models\SavingProductGlMapping';
                $description = 'Initial Deposit ' . $account->account_number;
                $category = 'SAO';
                $amount = $account->initial_deposit_amount;
                $dr_branch = Auth::user()->branch_id;
                $cr_branch = $account->branch_id;
                $cheque_no = '';
                $date = $account->opening_date;
                $created_by = Auth::user()->id;

                $gl_transaction = $this->savingGlTransactions($debit_entry, $credit_entry, $model, $account, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by, $dr_gl_id);

                if (!$gl_transaction['success']) {
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }

                /* Inter Bank Transaction */
                $from_branch = $dr_branch;
                $to_branch = $cr_branch;
                $description = $description . ' (IBT)';
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = 'CR';
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, $category . 'IT', $amount);

                    if (!$interBranchGlTransaction['success']) {
                        return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    }
                }
                /* ********************** */
                DB::commit();
                return response()->json([
                    'message' => 'Account approved Successfully',
                    'status' => true,
                    'data' =>[
                        'account_number' => $account->account_number,
                        'account_opening_date' => $account->opening_date,
                        'account_type' => $account->account_type,
                        'product_name' => $account->product->name,
                        'customer_full_name' => $account->customer->full_name,
                        'customer_name_with_initial' => $account->customer->name_with_initial,
                        'customer_dob' => $account->customer->dob,
                        'customer_mobile_no' => $account->customer->mobile_no,
                        'customer_address' => $account->customer->permanent_address,
                        'customer_nic' => $account->customer->nic
                    ]
                ], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject(Request $request)
    {
        try {
            DB::beginTransaction();
            $input = $request->all();
            $input['rejected_by'] = auth()->user()->id;
            $input['status'] = 'rejected';
            $product = SavingAccount::find($request->reject_account_id);
            $product->update($input);
            DB::commit();
            if ($product) {
                return response()->json(['message' => 'Account reject Successfully', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function close(Request $request)
    {
        try {
            DB::beginTransaction();
            $input = $request->all();
            $input['closed_by'] = auth()->user()->id;
            $input['status'] = 'closed';
            $account = SavingAccount::find($request->close_account_id);
            $account->update($input);
            DB::commit();
            if ($account) {
                return response()->json(['message' => 'Account reject Successfully', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getAccounts()
    {
        try {
            return SavingAccount::with(['customer:id,nic'])
                ->select('id', 'account_number', 'customer_id')
                ->where('status', 'active')
                ->get();
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getAccountById($id)
    {
        try {
            return SavingAccount::with('customer')->find($id);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    //passbook cover
    public function update_passbook_when_approved(Request $request){

        $account_number = $request->query('account_number');
        $account_opening_date = $request->query('account_opening_date');
        $account_type = $request->query('account_type');
        $account_product = $request->query('account_product');
        $customer_full_name = $request->query('customer_full_name');
        $customer_name_with_initial = $request->query('customer_name_with_initial');
        $customer_nic = $request->query('customer_nic');
        $customer_dob = $request->query('customer_dob');
        $customer_mobile_no = $request->query('customer_mobile_no');
        $customer_address = $request->query('customer_address');
        $passbook_cover = true;

        return view('grouploan::SavingPassBook.PassBookUpdate-Print.index', compact(
            'account_number',
            'account_opening_date',
            'account_type',
            'account_product',
            'customer_full_name',
            'customer_name_with_initial',
            'customer_nic',
            'customer_dob',
            'customer_mobile_no',
            'customer_address',
            'passbook_cover'
        ));
    }

    //passbook transactions
    public function update_passbook_transaction(Request $request){
        $account_number = $request->query('account_number');
        $date_range = $request->query('date_range');

        $account_data = SavingAccount::with('customer', 'product')
            ->where('account_number', $account_number)
            ->first();



        //ensure statement is a boolean
        $statement = filter_var($request->query('statement') ?? false, FILTER_VALIDATE_BOOLEAN);
        $passbook_update = filter_var($request->query('passbook_update') ?? false, FILTER_VALIDATE_BOOLEAN);

        $startDate = null;
        $endDate = null;

         $dates = explode(' to ', $request->query('date_range'));
            if (count($dates) === 2) {
                $startDate = Carbon::parse($dates[0])->startOfDay()->format('Y-m-d');
                $endDate = Carbon::parse($dates[1])->endOfDay()->format('Y-m-d');
            }

        //dd($startDate, $endDate);


        //dd($request->all());

        if ($date_range) {
            $data = SavingAccountTransaction::with('account.customer')
            ->when($account_number, function($query) use ($account_number) {
                $query->whereHas('account', function($query) use ($account_number) {
                    $query->where('account_number', $account_number);
                });
            })
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->oldest()
            ->get();

        }
        else{
        $data = SavingAccountTransaction::with('account.customer')
        ->when($account_number, function($query) use ($account_number) {
            $query->whereHas('account', function($query) use ($account_number) {
                $query->where('account_number', $account_number);
            });
        })
        ->whereHas('account', function($query) {
            $query->where(function($subQuery) {
                $subQuery->whereNull('last_printed_date')
                    ->orWhereColumn('saving_account_transactions.created_at', '>=', 'saving_accounts.last_printed_date');
            });
        })
        ->oldest()
        ->get();
        }

        $transaction_count = $data->count();


        return view('grouploan::SavingPassBook.PassBookUpdate-Print.index', compact(
            'data','passbook_update','statement','account_data','date_range','transaction_count'));



    }

public function set_lastupdate_date(Request $request)
{
    // Validate the request
    $request->validate([
        'account' => 'required|string'
    ]);

    $account_number = $request->account;
    $todayDate = Carbon::now()->format('Y-m-d H:i:s');

    DB::beginTransaction();

    try {
        // First check if account exists
        $accountExists = DB::table('saving_accounts')
                        ->where('account_number', $account_number)
                        ->exists();

        if (!$accountExists) {
            return response()->json([
                'success' => false,
                'message' => "Account not found: $account_number"
            ], 404);
        }

        // Update the account
        $affectedRows = DB::table('saving_accounts')
                        ->where('account_number', $account_number)
                        ->update(['last_printed_date' => $todayDate]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Passbook updated successfully',
            'updated_date' => $todayDate,
            'account_number' => $account_number
        ]);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => 'Failed to update passbook: ' . $e->getMessage()
        ], 500);
    }
}

    public function generatePdf(Request $request)
    {
        $account_number = $request->query('account_number');
        $date = $request->query('date');
        $ref_no = $request->query('ref_no');

        $pdf = new Fpdi();

        // Convert cm to mm (1cm = 10mm)
            $slipWidth = 195;  // 19.5cm in mm
            $slipHeight = 105; // 10.5cm in mm

            // Set margins to 0 and disable auto page break
            $pdf->SetMargins(0, 0, 0);
            $pdf->SetAutoPageBreak(false, 0);

            // Add a page with custom dimensions (in landscape if needed)
            $pdf->AddPage('L', [$slipWidth, $slipHeight]); // 'L' for Landscape mode

            // Set font (adjust as needed)
            $pdf->SetFont('Helvetica', '', 10);

            // Position text in upper left corner (adjust x and y as needed)
            $x = 10; // 10mm from left
            $y = 10; // 10mm from top

            $pdf->SetXY($x, $y);
            $pdf->Cell(0, 0, "Account Number: " . $account_number);

            $y += 5; // Move down 5mm for next line
            $pdf->SetXY($x, $y);
            $pdf->Cell(0, 0, "Date: " . $date);

            $y += 5; // Move down 5mm for next line
            $pdf->SetXY($x, $y);
            $pdf->Cell(0, 0, "Reference No: " . $ref_no);

            // Output the PDF
            ob_clean();
            header('Content-Type: application/pdf');
            $pdf->Output('slip.pdf', 'I');
            exit;
    }
}
