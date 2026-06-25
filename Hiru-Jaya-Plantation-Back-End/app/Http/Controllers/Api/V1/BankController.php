<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\StoreBankRequest;
use App\Services\Api\V1\BankService;
use App\Http\Resources\Api\V1\BankResource;
use App\Http\Resources\Api\V1\BankCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class BankController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, BankService $bankService)
    {
        try {
            $banks = $bankService->filter($request->all());

            return responseSuccess(new BankCollection($banks));
        } catch (Throwable $th) {
            Log::error('Banks show failed', ['error' => $th]);

            return responseError(__('Banks not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBankRequest $request ,  BankService $bankService)
    {
         DB::beginTransaction();
        try {
            $bank = $bankService->create($request->validated());
            DB::commit();

            return responseSuccess(new BankResource($bank));
        } catch (Throwable $th) {
           // dd($th);
            Log::error('Bank creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__(' Bank Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $bank = Bank::findOrFail($id);

            return responseSuccess(new BankResource($bank));
        } catch (Throwable $th) {
            Log::error('Bank show failed', ['error' => $th]);

            return responseError(__('Bank not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreBankRequest $request,BankService $bankService , string $id)
    {
         DB::beginTransaction();
        try {
            $bank = Bank::findOrFail($id);
            $bank = $bankService->update($bank, $request->validated());
            DB::commit();

            return responseSuccess(new BankResource($bank));
        } catch (Throwable $th) {
            Log::error('Bank update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function delete_bank(BankService $bankService , $id){
        DB::beginTransaction();
        try{
            $bank = Bank::findOrFail($id);
            $bankService->delete($bank);
            DB::commit();

            return responseSuccess(__('Bank deleted successfully'));
        } catch (Throwable $th) {
            // dd($th);
            DB::rollBack();
            Log::error('Bank delete failed', ['error' => $th->getMessage()]);
            return responseError(__('Delete failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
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
