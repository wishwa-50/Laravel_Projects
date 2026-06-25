<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\BankBranch;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\StoreBankBranchRequest;
use App\Services\Api\V1\BankBranchService;
use App\Http\Resources\Api\V1\BankBranchResource;
use App\Http\Resources\Api\V1\BankBranchCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class BankBranchController extends Controller
{

    public function __construct()
    {

        $this->middleware('auth');
        $this->middleware('admin-bank_branch-create_bank_branch', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-bank_branch-view_bank_branch', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-bank_branch-edit_bank_branch', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-bank_branch-delete_bank_branch', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, BankBranchService $bankbranchService)
    {
        try {
            $bankbranches = $bankbranchService->filter($request->all());

            return responseSuccess(new BankBranchCollection($bankbranches));
        } catch (Throwable $th) {
            Log::error('Bank Branches show failed', ['error' => $th]);

            return responseError(__('Bank Branches not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBankBranchRequest $request, BankBranchService $bankbranchService)
    {
        DB::beginTransaction();
        try {
            $bankbranch = $bankbranchService->create($request->validated());
            DB::commit();

            return responseSuccess(new BankBranchResource($bankbranch));
        } catch (Throwable $th) {
            // dd($th);
            Log::error('BankBranch creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__(' Bank Branch Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $bankbranch = BankBranch::findOrFail($id);

            return responseSuccess(new BankBranchResource($bankbranch));
        } catch (Throwable $th) {
            Log::error('BankBranch show failed', ['error' => $th]);

            return responseError(__('Bank Branch not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreBankBranchRequest $request, BankBranchService $bankbranchService, string $id)
    {
        DB::beginTransaction();
        try {
            $bankbranch = BankBranch::findOrFail($id);
            $bankbranch = $bankbranchService->update($bankbranch, $request->validated());
            DB::commit();

            return responseSuccess(new BankBranchResource($bankbranch));
        } catch (Throwable $th) {
            Log::error('Bank Branch update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function delete_bankbranch(BankBranchService $bankbranchService, $id)
    {
        DB::beginTransaction();
        try {
            $bankBranch = BankBranch::findOrFail($id);
            $bankbranchService->delete($bankBranch);
            DB::commit();

            return responseSuccess(__('Bank Branch deleted successfully'));
        } catch (Throwable $th) {
            // dd($th);
            DB::rollBack();
            Log::error('Bank Branch delete failed', ['error' => $th->getMessage()]);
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
