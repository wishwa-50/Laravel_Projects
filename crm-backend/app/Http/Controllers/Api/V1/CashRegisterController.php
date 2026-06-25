<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CashierHasUser;
use App\Models\CashRegister;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\StoreCashRegisterRequest;
use App\Services\Api\V1\CashRegisterService;
use App\Http\Resources\Api\V1\CashRegisterResource;
use App\Http\Resources\Api\V1\CashRegisterCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class CashRegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, CashRegisterService $cashRegisterService)
    {
        try {
            $cashRegisters = $cashRegisterService->filter($request->all());

            return responseSuccess(new CashRegisterCollection($cashRegisters));
        } catch (Throwable $th) {
            Log::error('CashRegisters show failed', ['error' => $th]);

            return responseError(__('CashRegisters not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCashRegisterRequest $request ,  CashRegisterService $cashRegisterService)
    {
         DB::beginTransaction();
        try {
             $exist_active_user = CashierHasUser::with('cashier')
                ->where('cashier_id', $request->cashier_id)
                ->where('status', 'active') // Check if cashier has an active user
                ->first();
            if ($exist_active_user) {
                return responseError(__("You are already assigned to Cashier {$exist_active_user->cashier->code}. You cannot create another cash register."),Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            $exist_user = CashierHasUser::with('cashier')->where('cashier_id', $request->cashier_id)
                ->where('user_id', Auth::user()->id)
                ->first();

            if(is_null($exist_user)){
                return responseError(__("You are not assigned to Cashier"),Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            if(!empty($exist_user) && $exist_user->status == 'active'){
                $cashierCode = $exist_user->cashier->code ?? 'N/A';
                return responseError(__("You are already assigned to Cashier {$cashierCode}. You cannot create another cash register."),Response::HTTP_INTERNAL_SERVER_ERROR);
            }
            $cashRegister = $cashRegisterService->create($request->validated());
            DB::commit();

            return responseSuccess(new CashRegisterResource($cashRegister));
        } catch (Throwable $th) {
           dd($th);
            Log::error('CashRegister creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__(' CashRegister Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $cashRegister = CashRegister::findOrFail($id);

            return responseSuccess(new CashRegisterResource($cashRegister));
        } catch (Throwable $th) {
            Log::error('CashRegister show failed', ['error' => $th]);

            return responseError(__('CashRegister not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCashRegisterRequest $request,CashRegisterService $cashRegisterService , string $id)
    {
         DB::beginTransaction();
        try {
            $cashRegister = CashRegister::findOrFail($id);
            $cashRegister = $cashRegisterService->update($cashRegister, $request->validated());
            DB::commit();

            return responseSuccess(new CashRegisterResource($cashRegister));
        } catch (Throwable $th) {
            Log::error('CashRegister update failed', ['error' => json_encode($th)]);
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
