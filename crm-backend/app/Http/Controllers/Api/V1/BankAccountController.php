<?php

namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Http\Resources\Api\V1\BankAccountCollection;
use App\Http\Resources\Api\V1\BankAccountResource;
use App\Http\Requests\Api\V1\StoreBankAccountRequest;
use Illuminate\Http\Request;
use App\Services\Api\V1\BankAccountService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use App\Enums\BankAccountType;
use Throwable;

class BankAccountController extends Controller
{

     public function __construct()
    {

        $this->middleware('auth');
        $this->middleware('admin-bank_accounts-create_bank_account', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-bank_accounts-view_bank_account', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-bank_accounts-edit_bank_account', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-bank_accounts-delete_bank_account', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, BankAccountService $bankaccountService)
    {
        try {
            $bankaccounts = $bankaccountService->filter($request->all());

            return responseSuccess(new BankAccountCollection($bankaccounts));
        } catch (Throwable $th) {
            Log::error('BankAccounts show failed', ['error' => $th]);

            return responseError(__('BankAccounts not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBankAccountRequest $request, BankAccountService $bankaccountService)
    {

        DB::beginTransaction();
        try {
            //dd($request->all());
            $bankaccount = $bankaccountService->create($request->validated());
            DB::commit();

            return responseSuccess(new BankAccountResource($bankaccount));
        } catch (Throwable $th) {
            dd($th);
            Log::error('BankAccount creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__('BankAccount Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $bankaccount = BankAccount::findOrFail($id);

            return responseSuccess(new BankAccountResource($bankaccount));
        } catch (Throwable $th) {
            Log::error('BankAccount show failed', ['error' => $th]);

            return responseError(__('BankAccount not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreBankAccountRequest $request, BankAccountService $bankaccountService, string $id)
    {

        DB::beginTransaction();
        try {
            $bankaccount = BankAccount::findOrFail($id);
            $bankaccount = $bankaccountService->update($bankaccount, $request->validated());
            DB::commit();

            return responseSuccess(new BankAccountResource($bankaccount));
        } catch (Throwable $th) {
            Log::error('BankAccount update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
