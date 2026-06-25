<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CommissionRate;
use App\Models\CommissionType;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\StoreCommissionRateRequest;
use App\Services\Api\V1\CommissionRateService;
use App\Http\Resources\Api\V1\CommissionRateResource;
use App\Http\Resources\Api\V1\CommissionRateCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class CommissionRateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, CommissionRateService $commissionRateService)
    {
        try {
            $commission_rates = $commissionRateService->filter($request->all());

            return responseSuccess(new CommissionRateCollection($commission_rates));
        } catch (Throwable $th) {
            Log::error('commission_rates show failed', ['error' => $th]);

            return responseError(__('commission_rates not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(StoreCommissionRateRequest $request ,  CommissionRateService $commissionRateService)
    // {
    //      DB::beginTransaction();
    //     try {
    //         $commission_rate = $commissionRateService->create($request->validated());
    //         DB::commit();

    //         return responseSuccess(new CommissionRateResource($commission_rate));
    //     } catch (Throwable $th) {
    //        // dd($th);
    //         Log::error('CommissionRate creation failed', ['error' => $th]);
    //         DB::rollBack();
    //         return responseError(__(' CommissionRate Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
    //     }
    // }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $commission_rate = CommissionRate::findOrFail($id);

            return responseSuccess(new CommissionRateResource($commission_rate));
        } catch (Throwable $th) {
            Log::error('CommissionRate show failed', ['error' => $th]);

            return responseError(__('CommissionRate not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCommissionRateRequest $request,CommissionRateService $commissionRateService , string $id)
    {
         DB::beginTransaction();
        try {
            $commission_rate = CommissionRate::findOrFail($id);
            $commission_rate = $commissionRateService->update($commission_rate, $request->validated());
            DB::commit();

            return responseSuccess(new CommissionRateResource($commission_rate));
        } catch (Throwable $th) {
            Log::error('CommissionRate update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // public function delete_commission_rate(CommissionRateService $commissionRateService , $id){
    //     DB::beginTransaction();
    //     try{
    //         $commission_rate = CommissionRate::findOrFail($id);
    //         $commissionRateService->delete($commission_rate);
    //         DB::commit();

    //         return responseSuccess(__('CommissionRate deleted successfully'));
    //     } catch (Throwable $th) {
    //         // dd($th);
    //         DB::rollBack();
    //         Log::error('CommissionRate delete failed', ['error' => $th->getMessage()]);
    //         return responseError(__('Delete failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
    //     }
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function get_commissions_types(){
         try {
            $commission_types = CommissionType::all();

            return responseSuccess($commission_types);
        } catch (Throwable $th) {
            Log::error('CommissionRate show failed', ['error' => $th]);

            return responseError(__('CommissionRate not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function get_rates_by_commissions_types($id){
        try {
            $commission_rates = CommissionRate::where('commission_type_id',$id)->get();

            return responseSuccess(new CommissionRateCollection($commission_rates));
        } catch (Throwable $th) {
            Log::error('commission_rates show failed', ['error' => $th]);

            return responseError(__('commission_rates not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
