<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\StoreBranchRequest;
use App\Services\Api\V1\BranchService;
use App\Http\Resources\Api\V1\BranchResource;
use App\Http\Resources\Api\V1\BranchCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class BranchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, BranchService $branchService)
    {
        try {
            $branches = $branchService->filter($request->all());

            return responseSuccess(new BranchCollection($branches));
        } catch (Throwable $th) {
            Log::error('Branches show failed', ['error' => $th]);

            return responseError(__('Branches not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBranchRequest $request ,  BranchService $branchService)
    {
         DB::beginTransaction();
        try {
            $branch = $branchService->create($request->validated());
            DB::commit();

            return responseSuccess(new BranchResource($branch));
        } catch (Throwable $th) {
           dd($th);
            Log::error('Branch creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__(' Branch Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $branch = Branch::findOrFail($id);

            return responseSuccess(new BranchResource($branch));
        } catch (Throwable $th) {
            Log::error('Branch show failed', ['error' => $th]);

            return responseError(__('Branch not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreBranchRequest $request,BranchService $branchService , string $id)
    {
         DB::beginTransaction();
        try {
            $branch = Branch::findOrFail($id);
            $branch = $branchService->update($branch, $request->validated());
            DB::commit();

            return responseSuccess(new BranchResource($branch));
        } catch (Throwable $th) {
            Log::error('Branch update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function delete_branch(BranchService $branchService , $id ){
         DB::beginTransaction();
        try {
            $branch = Branch::findOrFail($id);

            $branchService->delete($branch);
            DB::commit();

            return responseSuccess(__('Branch deleted successfully'));
        } catch (Throwable $th) {
            // dd($th);
            DB::rollBack();
            Log::error('Branch delete failed', ['error' => $th->getMessage()]);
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
