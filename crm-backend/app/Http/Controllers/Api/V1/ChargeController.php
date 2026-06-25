<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ChargesRequest;
use App\Http\Resources\Api\V1\ProposalChargeHistoryCollection;
use App\Models\ProposalHasCharges;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Services\Api\V1\ProposalHasChargesService;
use App\Http\Resources\Api\V1\ProposalHasChargesResource;
use App\Http\Resources\Api\V1\ProposalHasChargesCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class ChargeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, ProposalHasChargesService $proposalHasChargesService)
    {
        try {
            $charges = $proposalHasChargesService->filter($request->all());

            return responseSuccess(new ProposalHasChargesCollection($charges));
        } catch (Throwable $th) {
            Log::error('Charges show failed', ['error' => $th]);

            return responseError(__('Charges not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function get_payments(Request $request, ProposalHasChargesService $proposalHasChargesService)
    {
        try {
            $payments = $proposalHasChargesService->get_payments_filter($request->all());

            return responseSuccess(new ProposalChargeHistoryCollection($payments->load('proposal_charge.proposal.policy')));
        } catch (Throwable $th) {
            dd($th);
            Log::error('Charges show failed', ['error' => $th]);

            return responseError(__('Charges not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

     /**
     * Display the specified resource.
     */

    public function show(string $id)
    {
        try {
            $charge = ProposalHasCharges::findOrFail($id);

            return responseSuccess(new ProposalHasChargesResource($charge));
        } catch (Throwable $th) {
            Log::error('ProposalHasCharges show failed', ['error' => $th]);

            return responseError(__('ProposalHasCharges not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function get_pending()
    {
        try {
            $charges = ProposalHasCharges::where('status', 'pending')->get();
            return responseSuccess(new ProposalHasChargesCollection($charges));
        } catch (Throwable $th) {
            // dd($th);
            Log::error('get pending charges failed', ['error' => $th]);
            return responseError(__('pending charges not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function pay_charge(ChargesRequest $request, ProposalHasChargesService $proposalHasChargesService, string $id)
    {
        DB::beginTransaction();
        try {
            $charge = ProposalHasCharges::findOrFail($id);
            $charge_status = $proposalHasChargesService->pay_charge($charge, $request->validated());
            if ($charge_status === 1) {
                return responseError(__('Already paid and settled'), Response::HTTP_BAD_REQUEST);
            }
            if ($charge_status === 2) {
                return responseError(__('Amount is greater than total amount.'), Response::HTTP_BAD_REQUEST);
            }
             if ($charge_status === 3) {
                return responseError(__('You have to register '), Response::HTTP_BAD_REQUEST);
            }
             if ($charge_status === 4) {
                return responseError(__('You have to pay the full payment for full payment plan proposal'), Response::HTTP_BAD_REQUEST);
            }
            DB::commit();
            return responseSuccess(__('Charges paid successfully'));
        } catch (Throwable $th) {
            // dd($th);
            Log::error('get pending charges failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__('pending charges not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

}
