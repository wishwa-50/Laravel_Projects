<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\PaymentCollectionChequeCollection;
use App\Models\CashierHasUser;
use App\Models\CashRegister;
use App\Models\ChequeBank;
use App\Models\PaymentCollectionCheque;
use App\Models\ProposalChargeHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\StoreChequeBankRequest;
use App\Services\Api\V1\ChequeBankService;
use App\Http\Resources\Api\V1\ChequeBankResource;
use App\Http\Resources\Api\V1\ChequeBankCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class ChequeBankController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, ChequeBankService $chequeBankService)
    {
        try {
            $chequeBanks = $chequeBankService->filter($request->all());

            return responseSuccess(new ChequeBankCollection($chequeBanks));
        } catch (Throwable $th) {
            Log::error('CashIn Bank show failed', ['error' => $th]);

            return responseError(__('CashIn Bank not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function get_cheques()
    {
        try {
            $startDate = Carbon::now()->startOfDay();
            $endDate = Carbon::now()->endOfDay();
            $cash_register = CashRegister::where('user_id', auth()->user()->id)->where('status', 1)->latest('id')->first();

            $paymentCollectionCheques = PaymentCollectionCheque::latest()
                ->whereBetween('created_at', [$startDate, $endDate])
                ->where('cash_register_id', $cash_register->id)
            ->get();
            return responseSuccess(new PaymentCollectionChequeCollection($paymentCollectionCheques));

        } catch (Throwable $th) {
            // dd($th);
            Log::error('Get Cheques failed', ['error' => $th]);

            return responseError(__('Get Cheques failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreChequeBankRequest $request, ChequeBankService $chequeBankService)
    {
        DB::beginTransaction();
        try {
            $chequeBank = $chequeBankService->create($request->validated());
            if ($chequeBank === 1) {
                return responseError(__('You must Cash Register first'), Response::HTTP_BAD_REQUEST);
            }
            if ($chequeBank === 2) {
                return responseError(__('GL Transaction Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
            }
            if ($chequeBank === 3) {
                return responseError(__('Inter Branch gl transaction failed'), Response::HTTP_BAD_REQUEST);
            }
            if ($chequeBank === 4) {
                return responseError(__('Insufficient cheque in hand'), Response::HTTP_BAD_REQUEST);
            }
            DB::commit();
            return responseSuccess(new ChequeBankResource($chequeBank), 'Cash in banked successfully');
        } catch (Throwable $th) {
            dd($th);
            Log::error('ChequeBank creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__(' ChequeBank Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $chequeBank = ChequeBank::findOrFail($id);

            return responseSuccess(new ChequeBankResource($chequeBank));
        } catch (Throwable $th) {
            Log::error('ChequeBank show failed', ['error' => $th]);

            return responseError(__('ChequeBank not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreChequeBankRequest $request, ChequeBankService $chequeBankService, string $id)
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
