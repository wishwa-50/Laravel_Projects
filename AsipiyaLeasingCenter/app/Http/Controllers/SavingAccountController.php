<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerSavingAccount;
use App\Models\SavingAccountLog;
use App\Services\SavingAccountService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class SavingAccountController extends Controller
{
    public function index()
    {
        $branchId = (int) session('branch_id');

        $customers = DB::table('customers')
            ->select('id', 'customer_code', 'first_name', 'last_name')
            ->where('branch_id', $branchId)              // ✅ branch filter
            ->orderBy('first_name')
            ->limit(500)
            ->get();

        return view('pages.saving_accounts.index', compact('customers'));
    }
    // ----------------------------
    // AJAX: Accounts list
    // ----------------------------
    public function ajaxList(Request $request)
    {
        $branchId = (int) session('branch_id');

        $perPage = (int) ($request->get('per_page', 10));
        if ($perPage < 5) $perPage = 5;
        if ($perPage > 100) $perPage = 100;

        $q = CustomerSavingAccount::query()
            ->whereHas('customer', function ($w) use ($branchId) {
                $w->where('branch_id', $branchId);
            })
            ->with(['customer' => function ($w) {
                $w->select('id', 'First_Name', 'Last_Name', 'customer_code', 'Contact_No', 'branch_id');
            }])
            ->orderByDesc('id');

        if ($request->filled('account_no')) {
            $q->where('account_no', 'like', '%' . $request->account_no . '%');
        }

        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'])) {
            $q->where('account_status', $request->status);
        }

        if ($request->filled('customer_id')) {
            $q->where('customer_id', $request->customer_id);
        }

        // ✅ paginate
        $p = $q->paginate($perPage);

        $data = collect($p->items())->map(function ($acc) {
            $cus = $acc->customer;
            $cusName = trim(($cus->First_Name ?? '') . ' ' . ($cus->Last_Name ?? ''));

            return [
                'id'          => $acc->id,
                'account_no'  => $acc->account_no,
                'open_date'   => $acc->open_date ? \Carbon\Carbon::parse($acc->open_date)->format('Y-m-d') : null,
                'balance'     => number_format((float)$acc->balance, 2, '.', ','),
                'interest'    => number_format((float)$acc->interest_rate, 2, '.', ','),
                'status'      => $acc->account_status,
                'customer'    => [
                    'id'         => $cus->id ?? null,
                    'cus_number' => $cus->customer_code ?? '-',
                    'name'       => $cusName ?: '-',
                    'contact'    => $cus->Contact_No ?? '-',
                ],
            ];
        })->values();

        return response()->json([
            'status' => true,
            'data'   => $data,
            'meta'   => [
                'current_page' => $p->currentPage(),
                'last_page'    => $p->lastPage(),
                'per_page'     => $p->perPage(),
                'total'        => $p->total(),
                'from'         => $p->firstItem(),
                'to'           => $p->lastItem(),
            ],
        ]);
    }

    // ----------------------------
    // AJAX: Logs for one account
    // ----------------------------
    public function ajaxLogs(CustomerSavingAccount $account, Request $request)
    {
        $perPage = (int)($request->get('per_page', 10));
        if ($perPage < 5) $perPage = 5;
        if ($perPage > 100) $perPage = 100;

        $p = $account->logs()
            ->orderByDesc('id')
            ->paginate($perPage);

        $logs = collect($p->items())->map(function ($log) {
            return [
                'id'          => $log->id,
                'date_time'   => $log->date_time,
                'type'        => $log->type,
                'type_id'     => $log->type_id,
                'description' => $log->description,
                'credit'      => number_format((float)$log->credit, 2, '.', ','),
                'debit'       => number_format((float)$log->debit, 2, '.', ','),
                'balance'     => number_format((float)$log->balance, 2, '.', ','),
            ];
        })->values();

        return response()->json([
            'status'  => true,
            'account' => [
                'id'         => $account->id,
                'account_no' => $account->account_no,
                'balance'    => number_format((float)$account->balance, 2, '.', ','),
                'status'     => $account->account_status,
            ],
            'logs' => $logs,
            'meta' => [
                'current_page' => $p->currentPage(),
                'last_page'    => $p->lastPage(),
                'per_page'     => $p->perPage(),
                'total'        => $p->total(),
                'from'         => $p->firstItem(),
                'to'           => $p->lastItem(),
            ],
        ]);
    }

    // ----------------------------
    // Create saving account + opening log
    // ----------------------------
    public function store(Request $request)
    {
        $request->validate([
            'customer_id'   => ['required', 'exists:customers,id'],
            'account_no'    => ['required', 'string', 'max:50', 'unique:customer_saving_accounts,account_no'],
            'open_date'     => ['required', 'date'],
            'balance'       => ['required', 'numeric', 'min:0'],
            'interest_rate' => ['required', 'numeric', 'min:0'],
            'interest_type' => ['nullable', 'string', 'max:45'],
            'account_status'=> ['nullable', 'in:active,inactive'],
        ]);

        $userId = user_data('idUser');
        Log::info($userId);

        return DB::transaction(function () use ($request, $userId) {

            $account = CustomerSavingAccount::create([
                'customer_id'    => $request->customer_id,
                'account_no'     => $request->account_no,
                'open_date'      => $request->open_date,
                'balance'        => $request->balance,
                'interest_rate'  => $request->interest_rate,
                'interest_type'  => $request->interest_type,
                'account_status' => $request->account_status ?? 'active',
                'created_by'     => $userId ?: null,
            ]);


            // opening log (MATCH DB COLUMNS)
            SavingAccountLog::create([
                'Customer_Saving_Account_idCustomer_Saving_Account' => $account->id,
                'Date_Time'   => now()->format('Y-m-d H:i:s'),
                'Type'        => 'opening',
                'Type_Id'     => '',
                'Description' => 'Account opened',
                'Credit'      => (string)((float)$request->balance),
                'Debit'       => '0',
                'Balance'     => (string)((float)$request->balance),
            ]);


            return response()->json([
                'status' => true,
                'message' => 'Saving account created successfully.',
                'id' => $account->id
            ]);
        });
    }

    public function transact(Request $request, SavingAccountService $service)
    {
        $request->validate([
            'account_id'      => 'required|integer',
            'action'          => 'required|in:deposit,withdraw',
            'amount'          => 'required|numeric|min:0.01',
            'description'     => 'nullable|string|max:255',
            'cash_or_bank'    => 'required|in:cash,bank',
            'bank_account_id' => 'nullable|integer'
        ]);

        try {

            $userId   = (int)(session('user_id') ?? auth()->id() ?? 0);
            $branchId = (int) session('branch_id'); // ⭐ IMPORTANT

            $result = $service->transact(
                $branchId,                                // ⭐ NEW PARAM 1
                (int)$request->account_id,
                (float)$request->amount,
                (string)$request->action,
                $request->description,
                null,
                $userId,
                null,
                (string)$request->cash_or_bank,           // ⭐ NEW PARAM
                $request->bank_account_id
                    ? (int)$request->bank_account_id
                    : null
            );

            return response()->json([
                'status'  => true,
                'message' => 'Transaction saved successfully.',
                'account' => [
                    'id'         => $result['account']->id,
                    'account_no' => $result['account']->account_no,
                    'balance'    => number_format((float)$result['account']->balance,2,'.',','),
                    'status'     => $result['account']->account_status,
                ],
                'log' => [
                    'id'          => $result['log']->id,
                    'date_time'   => $result['log']->date_time,
                    'type'        => $result['log']->type,
                    'type_id'     => $result['log']->type_id,
                    'description' => $result['log']->description,
                    'credit'      => number_format((float)$result['log']->credit,2,'.',','),
                    'debit'       => number_format((float)$result['log']->debit,2,'.',','),
                    'balance'     => number_format((float)$result['log']->balance,2,'.',','),
                ],
            ]);

        } catch (ValidationException $e) {

            return response()->json([
                'status'  => false,
                'message' => collect($e->errors())->flatten()->first(),
                'errors'  => $e->errors(),
            ],422);

        } catch (\Throwable $e) {

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage() ?: 'Server error.',
            ],500);
        }
    }



    public function customerSearch(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        // Select2 needs at least something to search
        if ($q === '' || mb_strlen($q) < 1) {
            return response()->json(['results' => []]);
        }

        // OPTIONAL: branch filter if you use branch-based tables
        // $branchId = (int) session('branch_id');

        // ⚠️ Change table/column names here ONLY if your customer table uses different ones.
        // I am using common names you already use in project: customer.cus_number, First_Name, Last_Name, contact, NIC
        $rows = DB::table('customer')
            ->select([
                'idCustomer as id',          // <-- if your PK is different, change here
                'cus_number',
                'First_Name',
                'Last_Name',
                'Contact_No',
                'NIC',
            ])
            ->where(function ($w) use ($q) {
                $w->where('cus_number', 'like', "%{$q}%")
                    ->orWhere('First_Name', 'like', "%{$q}%")
                    ->orWhere('Last_Name', 'like', "%{$q}%")
                    ->orWhere('Contact_No', 'like', "%{$q}%")
                    ->orWhere('NIC', 'like', "%{$q}%");
            })
            ->orderBy('First_Name')
            ->limit(20)
            ->get();

        $results = $rows->map(function ($c) {
            $name = trim(($c->First_Name ?? '') . ' ' . ($c->Last_Name ?? ''));

            return [
                'id'      => (string) ($c->id ?? ''),
                'text'    => $name !== '' ? $name : ($c->cus_number ?? ''),   // select2 fallback
                'name'    => $name,
                'code'    => $c->cus_number ?? '',
                'contact' => $c->Contact_No ?? '',
                'nic'     => $c->NIC ?? '',
            ];
        })->values();
        Log::info($results);
        // ✅ IMPORTANT: must return {results:[...]} because your JS uses res.results
        return response()->json(['results' => $results]);
    }





}
