<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CashierDelimitation;
use App\Models\CashRegister;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\StoreCashierDelimitationRequest;
use App\Services\Api\V1\CashierDelimitationService;
use App\Http\Resources\Api\V1\CashierDelimitationResource;
use App\Http\Resources\Api\V1\CashierDelimitationCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class CashierDelimitationController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $date = now()->format('Y-m-d');
            if ($request->date) {
                $date = $request->date;
            }
            return responseSuccess($date);

        } catch (Throwable $th) {
            Log::error('Delimitation failed', ['error' => $th]);

            return responseError(__('Delimitation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCashierDelimitationRequest $request, CashierDelimitationService $cashierDelimitationService)
    {
        DB::beginTransaction();
        try {

            if ($request->excess_cash > 1) {
                return responseError(__('Excess cash cannot be greater than 1.'), Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            if ($request->excess_cash < 0) {
                return responseError(__('Excess cash cannot be negative.'), Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            if ($request->total_payments > 0 && $request->total_cash_in_hand <= 0) {
                return responseError(__('Please check cashier delimitation.'), Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            // $cashierDelimitation = $cashierDelimitationService->create($request->validated());
            $cashierDelimitation = $cashierDelimitationService->create($request->all());

            if($cashierDelimitation === 1){
                 return responseError(__('Please register cash before proceeding.'), Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            DB::commit();

            return responseSuccess(new CashierDelimitationResource($cashierDelimitation));
        } catch (Throwable $th) {
            dd($th);
            Log::error('CashierDelimitation creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__(' CashierDelimitation Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function get_date(){
        try {
            $date = now()->format('Y-m-d');

            return responseSuccess($date);

        } catch (Throwable $th) {
            Log::error('Get date failed', ['error' => $th]);

            return responseError(__('Get date failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCashierDelimitationRequest $request, CashierDelimitationService $cashierDelimitationService, string $id)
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

    public function get_all_collection_data(Request $request, CashierDelimitationService $cashierDelimitationService)
    {
        try {

           $data = $cashierDelimitationService->get_collection_data($request->all());

            if($data === 1){
                 return responseError(__('Please register cash before proceeding.'), Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            return $data;
        } catch (Throwable $th) {
            dd($th);
            Log::error('Get all collection data failed', ['error' => $th]);

            return responseError(__('Get all collection data failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
