<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\PolicyStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\IssueCertificateRequest;
use App\Http\Requests\Api\V1\StorePolicyRequest;
use App\Models\Plant;
use App\Models\PlantState;
use App\Models\Policy;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Services\Api\V1\PolicyService;
use App\Http\Resources\Api\V1\PolicyResource;
use App\Http\Resources\Api\V1\PolicyCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class PolicyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, PolicyService $policyService)
    {
        try {
            $policies = $policyService->filter($request->all());

            return responseSuccess(new PolicyCollection($policies));
        } catch (Throwable $th) {
            // dd($th);
            Log::error('Policy show failed', ['error' => $th]);

            return responseError(__('Policies not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(StorePolicyRequest $request ,  PolicyService $policyService)
    // {
    //      DB::beginTransaction();
    //     try {
    //         $policy = $policyService->create($request->validated());
    //         DB::commit();

    //         return responseSuccess(new PolicyResource($policy));
    //     } catch (Throwable $th) {
    //        // dd($th);
    //         Log::error('Policy creation failed', ['error' => $th]);
    //         DB::rollBack();
    //         return responseError(__(' Policy Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
    //     }
    // }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $policy = Policy::findOrFail($id);

            return responseSuccess(new PolicyResource($policy));
        } catch (Throwable $th) {
            Log::error('Policy show failed', ['error' => $th]);

            return responseError(__('Policy not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StorePolicyRequest $request, PolicyService $policyService, string $id)
    {
        DB::beginTransaction();
        try {
            $policy = Policy::findOrFail($id);
            $policy = $policyService->update($policy, $request->validated());
            DB::commit();

            return responseSuccess(new PolicyResource($policy));
        } catch (Throwable $th) {
            Log::error('Policy update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function delete_policy(PolicyService $policyService, $id)
    {
        DB::beginTransaction();
        try {
            $policy = Policy::findOrFail($id);
            $policyService->delete($policy);
            DB::commit();

            return responseSuccess(__('Policy deleted successfully'));
        } catch (Throwable $th) {
            // dd($th);
            DB::rollBack();
            Log::error('Policy delete failed', ['error' => $th->getMessage()]);
            return responseError(__('Delete failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function issue_agreement(PolicyService $policyService, string $policyId)
    {
        DB::beginTransaction();
        try {
            $policy = Policy::findOrFail($policyId);
            if ($policy->policy_status == PolicyStatus::PROPOSAL_APPROVED->value) {
                $policyService->issue_agreement($policy);
                DB::commit();
                return responseSuccess(__('Agreement Issued successfully'));
            } else {
                return responseError(__('Check Policy Status First!!'), Response::HTTP_BAD_REQUEST);
            }
        } catch (Throwable $th) {
            Log::error('Policy agreement issue failed', ['error' => $th->getMessage()]);
            return responseError(__('Policy agreement issue failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function approve_agreement(PolicyService $policyService, string $policyId)
    {
        DB::beginTransaction();
        try {
            $policy = Policy::findOrFail($policyId);
            if ($policy->policy_status == PolicyStatus::AGREEMENT_ISSUED->value) {
                $approve_agreement = $policyService->approve_agreement($policy);
                if ($approve_agreement) {
                    DB::commit();
                } else {
                    return responseError(__('Something Went Wrong'), Response::HTTP_BAD_GATEWAY);
                }

                return responseSuccess(__('Agreement Approved successfully'));
            } else {
                return responseError(__('Check Policy Status First!!'), Response::HTTP_BAD_REQUEST);
            }
        } catch (Throwable $th) {
            dd($th);
            DB::rollBack();
            Log::error('Policy agreement approve failed', ['error' => $th->getMessage()]);
            return responseError(__('Policy agreement approve failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function get_120_completed_policies()
    {
        try {
            $policies = Policy::whereNotNull('agreement_issue_date')
                ->whereDate('agreement_issue_date', '<=', Carbon::now()->subDays(120))
                ->get();

            return responseSuccess(new PolicyCollection($policies));
        } catch (Throwable $th) {
            Log::error('Policy agreement approve failed', ['error' => $th->getMessage()]);
            return responseError(__('Policy agreement approve failed'), Response::HTTP_INTERNAL_SERVER_ERROR);

        }
    }

    public function issue_ownership_certificate(PolicyService $policyService, string $policyId)
    {
        DB::beginTransaction();
        try {
            $policy = Policy::findOrFail($policyId);
            $ownership = $policyService->issue_ownership_certificate($policy);
            if ($ownership === 1) {
                return responseError(__('Check Policy Status First!!'), Response::HTTP_BAD_REQUEST);
            }
            if ($ownership === 2) {
                return responseError(__('120 Days not completed'), Response::HTTP_BAD_REQUEST);
            }
            DB::commit();
            return responseSuccess(__('Certificate Issued successfully'));

        } catch (Throwable $th) {
            Log::error('Certifiacte issue failed', ['error' => $th->getMessage()]);
            return responseError(__('Certificate issue failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function approve_ownership_certificate(IssueCertificateRequest $request, PolicyService $policyService, string $policyId)
    {
        try {
            DB::beginTransaction();

            $policy = Policy::findOrFail($policyId);
            $ownership = $policyService->approve_ownership_certificate($policy, $request->validated());

            if ($ownership === 1) {
                return responseError(__('Check Policy Status First!!'), Response::HTTP_BAD_REQUEST);
            }
            if ($ownership === 2) {
                return responseError(__('Relevant state doesn\'t have available trees'), Response::HTTP_BAD_REQUEST);
            }

            DB::commit();
            return responseSuccess(__('Ownership certificates Approved successfully'));

        } catch (Throwable $th) {
            // dd($th);
            DB::rollBack();
            Log::error('Issue ownership certificate failed', ['error' => $th->getMessage()]);
            return responseError(__('Issue ownership certificate failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function reject_policy(PolicyService $policyService, string $policyId)
    {
        DB::beginTransaction();
        try {
            $policy = Policy::findOrFail($policyId);

                $policyService->reject_policy($policy);
                DB::commit();
                return responseSuccess(__('Policy Rejected successfully'));

        } catch (Throwable $th) {
            Log::error('Policy rejection failed', ['error' => $th->getMessage()]);
            return responseError(__('Policy rejection failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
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
