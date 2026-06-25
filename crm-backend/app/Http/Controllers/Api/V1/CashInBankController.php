<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CashierHasUser;
use App\Models\CashInBank;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\StoreCashInBankRequest;
use App\Services\Api\V1\CashInBankService;
use App\Http\Resources\Api\V1\CashInBankResource;
use App\Http\Resources\Api\V1\CashInBankCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class CashInBankController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, CashInBankService $cashInBankService)
    {
        try {
            $cashInBanks = $cashInBankService->filter($request->all());

            return responseSuccess(new CashInBankCollection($cashInBanks));
        } catch (Throwable $th) {
            Log::error('CashIn Bank show failed', ['error' => $th]);

            return responseError(__('CashIn Bank not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCashInBankRequest $request ,  CashInBankService $cashInBankService)
    {
         DB::beginTransaction();
        try {

            $cashInBank = $cashInBankService->create($request->validated());
            if($cashInBank === 1){
                return responseError(__('You must Cash Register first'), Response::HTTP_BAD_REQUEST);
            }
            if($cashInBank === 2){
                return responseError(__('GL Transaction Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
            }
            if($cashInBank === 3){
                return responseError(__('Inter Branch gl transaction failed'), Response::HTTP_BAD_REQUEST);
            }
             if($cashInBank === 4){
                return responseError(__('Insufficient cash in hand'), Response::HTTP_BAD_REQUEST);
            }
            DB::commit();
            return responseSuccess(new CashInBankResource($cashInBank),'Cash in banked successfully');
        } catch (Throwable $th) {
           dd($th);
            Log::error('CashInBank creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__(' CashInBank Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $cashInBank = CashInBank::findOrFail($id);

            return responseSuccess(new CashInBankResource($cashInBank));
        } catch (Throwable $th) {
            Log::error('CashInBank show failed', ['error' => $th]);

            return responseError(__('CashInBank not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCashInBankRequest $request,CashInBankService $cashInBankService , string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
