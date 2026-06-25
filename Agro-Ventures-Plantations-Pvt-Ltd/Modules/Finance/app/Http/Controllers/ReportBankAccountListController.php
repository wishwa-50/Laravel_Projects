<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\BankBranch;
use Modules\Admin\app\Models\Branch;
use Yajra\DataTables\DataTables;

class ReportBankAccountListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $csvExportService;

    public function __construct(CsvExportService $csvExportService)
    {
        $this->csvExportService = $csvExportService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data =  BankAccount::with('bank', 'bankBranch')
                ->when($request->bank, function ($q) use ($request) {
                    $q->where('bank', $request->bank);
                })
                ->when($request->bank_branch, function ($q) use ($request) {
                    $q->where('bank_branch', $request->bank_branch);
                });
            return DataTables::of($data)
                ->addIndexColumn()
                // ->addColumn('visible_product', function ($data) {
                //     $visible_product = '';
                //     foreach ($data->products as $product) {
                //         $visible_product .= ' <span class="badge bg-success m-1"> ' . $product->main_products->main_product . '</span>';
                //     }
                //     return $visible_product;
                // })
                ->addColumn('bankBranch', function ($data) {
                    return $data->bankBranch->bank_branch_name ?? '';
                })
                ->rawColumns(['action', 'visible_product'])
                ->make(true);
        }
        $banks = Bank::all();
        $bank_branches = BankBranch::all();
        return view('finance::report_bank_account_list', compact('banks', 'bank_branches'));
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
    public function store(Request $request): RedirectResponse
    {
        //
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

    public function exportCsvAll(Request $request)
    {
        $bankAccounts =  BankAccount::with('bank', 'bankBranch', 'products.main_products')
            ->when($request->bank, function ($q) use ($request) {
                $q->where('bank', $request->bank);
            })
            ->when($request->bank_branch, function ($q) use ($request) {
                $q->where('bank_branch', $request->bank_branch);
            })
            ->get();

        $headers = ['Id', 'Bank Name', 'Bank Branch Name', 'Account Type',  'Withdraw Limi', 'Account Name', 'Account No', 'Visible Product'];
        $data = $bankAccounts->map(function ($bankAccount) {
            $visible_product = '';
            foreach ($bankAccount->products as $product) {
                $visible_product .= $product->main_products->main_product . ', ';
            }
            return [
                $bankAccount->id,
                Bank::find($bankAccount->bank)->bank_name,
                BankBranch::find($bankAccount->bank_branch)->bank_branch_name,
                $bankAccount->account_type,
                $bankAccount->withdraw_limit,
                $bankAccount->account_name,
                $bankAccount->account_no,
                $visible_product,
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'bank_account_list_report.csv');
    }
}
