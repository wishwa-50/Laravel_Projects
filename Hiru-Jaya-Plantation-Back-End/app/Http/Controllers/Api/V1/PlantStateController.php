<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\PlantState;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\StorePlantStateRequest;
use App\Services\Api\V1\PlantStateService;
use App\Http\Resources\Api\V1\PlantStateResource;
use App\Http\Resources\Api\V1\PlantStateCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class PlantStateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, PlantStateService $plantStateService)
    {
        try {
            $plantStates = $plantStateService->filter($request->all());

            return responseSuccess(new PlantStateCollection($plantStates));
        } catch (Throwable $th) {
            Log::error('Plant States show failed', ['error' => $th]);

            return responseError(__('Plant States not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePlantStateRequest $request ,  PlantStateService $plantStateService)
    {
         DB::beginTransaction();
        try {
            $plantState = $plantStateService->create($request->validated());
            DB::commit();

            return responseSuccess(new PlantStateResource($plantState));
        } catch (Throwable $th) {
           // dd($th);
            Log::error('PlantState creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__(' PlantState Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $plantState = PlantState::findOrFail($id);

            return responseSuccess(new PlantStateResource($plantState));
        } catch (Throwable $th) {
            Log::error('PlantState show failed', ['error' => $th]);

            return responseError(__('PlantState not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StorePlantStateRequest $request,PlantStateService $plantStateService , string $id)
    {
         DB::beginTransaction();
        try {
            $plantState = PlantState::findOrFail($id);
            $plantState = $plantStateService->update($plantState, $request->validated());
            DB::commit();

            return responseSuccess(new PlantStateResource($plantState));
        } catch (Throwable $th) {
            Log::error('PlantState update failed', ['error' => json_encode($th)]);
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
