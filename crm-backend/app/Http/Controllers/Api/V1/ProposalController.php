<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ProposalStatus;
use App\Http\Controllers\Controller;
use App\Models\Policy;
use App\Models\Proposal;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\StoreProposalRequest;
use App\Services\Api\V1\ProposalService;
use App\Http\Resources\Api\V1\ProposalResource;
use App\Http\Resources\Api\V1\ProposalCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class ProposalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, ProposalService $proposalService)
    {
        try {
            $proposals = $proposalService->filter($request->all());

            return responseSuccess(new ProposalCollection($proposals));
        } catch (Throwable $th) {
            dd($th);
            Log::error('Proposals show failed', ['error' => $th]);

            return responseError(__('Proposals not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProposalRequest $request, ProposalService $proposalService)
    {
        DB::beginTransaction();
        try {
            $proposal = $proposalService->create($request->validated());

            if ($proposal === 1) {
                return responseError(__(' Plant plan and commission type missmatch'), Response::HTTP_BAD_REQUEST);
            }
            if ($proposal === 2) {
                return responseError(__(' Plant plan and commission type missmatch'), Response::HTTP_BAD_REQUEST);
            }
            if ($proposal === 3) {
                return responseError(__(' Land Plan is under development'), Response::HTTP_BAD_REQUEST);
            }
            if ($proposal === 4) {
                return responseError(__(' First installment should not be greater than total amount'), Response::HTTP_BAD_REQUEST);
            }
            if ($proposal === 5) {
                return responseError(__(' Total amount not correct'), Response::HTTP_BAD_REQUEST);
            }
            if ($proposal === 6) {
                return responseError(__(' Plant plan with given tree quantity'), Response::HTTP_BAD_REQUEST);
            }
            if ($proposal === 7) {
                return responseError(__(' Tree plan with given plant quantity'), Response::HTTP_BAD_REQUEST);
            }

            DB::commit();

            return responseSuccess(new ProposalResource($proposal), 'Proposal created successfully');
        } catch (Throwable $th) {
            // dd($th);
            Log::error('Proposal creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__(' Proposal Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $proposal = Proposal::findOrFail($id);

            return responseSuccess(new ProposalResource($proposal->load('trees.plant', 'trees.plant.plant_state')));
        } catch (Throwable $th) {
            Log::error('Proposal show failed', ['error' => $th]);

            return responseError(__('Proposal not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreProposalRequest $request, ProposalService $proposalService, string $id)
    {
        DB::beginTransaction();
        try {
            $proposal = Proposal::findOrFail($id);
            $policy = Policy::where('proposal_id', $proposal->id)->first();
            // dd($policy->policy_status);

            if ($policy->policy_status == 'ownership_certificate_issued' || $policy->policy_status == 'ownership_certificate_approved') {
                return responseError(__('Cant Update this Policy!! Ownership issued'), Response::HTTP_BAD_REQUEST);
            }

            $proposal = $proposalService->update($proposal, $request->validated());
            if ($proposal === 1) {
                return responseError(__(' Plant plan and commission type missmatch'), Response::HTTP_BAD_REQUEST);
            }
            if ($proposal === 2) {
                return responseError(__(' Plant plan and commission type missmatch'), Response::HTTP_BAD_REQUEST);
            }
            if ($proposal === 3) {
                return responseError(__(' Land Plan is under development'), Response::HTTP_BAD_REQUEST);
            }
            if ($proposal === 4) {
                return responseError(__(' First installment should not be greater than total amount'), Response::HTTP_BAD_REQUEST);
            }
            if ($proposal === 5) {
                return responseError(__(' Total amount not correct'), Response::HTTP_BAD_REQUEST);
            }
            if ($proposal === 6) {
                return responseError(__(' Plant plan with given tree quantity'), Response::HTTP_BAD_REQUEST);
            }
            if ($proposal === 7) {
                return responseError(__(' Tree plan with given plant quantity'), Response::HTTP_BAD_REQUEST);
            }

            DB::commit();

            return responseSuccess(new ProposalResource($proposal), 'Proposal updated successfully');
        } catch (Throwable $th) {
            dd($th);
            Log::error('Proposal update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function approve_proposal(ProposalService $proposalService, string $id)
    {
        DB::beginTransaction();
        try {
            $proposal = Proposal::findOrFail($id);

            if ($proposal->status === ProposalStatus::REJECTED->value) {
                return responseError('Cannot approve a rejectd proposal');
            } elseif ($proposal->status === ProposalStatus::APPROVED->value) {
                return responseError('Proposal is already approved');
            }

            $proposal = $proposalService->approve($proposal);
            DB::commit();

            return responseSuccess(new ProposalResource($proposal), 'Proposal approved successfully');
        } catch (Throwable $th) {
            // dd($th);
            Log::error('Proposal approval failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Proposal approval failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function reject_proposal($id)
    {
        DB::beginTransaction();
        try {
            $proposal = Proposal::findOrFail($id);

            if ($proposal->status === ProposalStatus::REJECTED->value) {
                return responseError('Proposal is already rejected');

            } elseif ($proposal->status === ProposalStatus::APPROVED->value) {
                return responseError('Cannot reject an approvd proposal');
            }

            $proposal->status = ProposalStatus::REJECTED->value;
            $proposal->save();
            DB::commit();

            return responseSuccess(new ProposalResource($proposal), 'Proposal rejected successfully');
        } catch (Throwable $th) {
            // dd($th);
            Log::error('Proposal reject failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Proposal approval failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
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
