<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\Permission;
use App\Enums\VillageStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreVillageRequest;
use App\Http\Resources\Api\V1\VillageCollection;
use App\Http\Resources\Api\V1\VillageResource;
use App\Models\Api\V1\Village;
use App\Services\Api\V1\VillageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class VillageController extends Controller
{
    // public static function middleware(): array
    // {
    //     return [
    //         new Middleware(Permission::CREATE_VILLAGE->forRoleOrPermission(), only: ['store']),
    //         new Middleware(Permission::SHOW_VILLAGE->forRoleOrPermission(), only: ['index', 'show']),
    //         new Middleware(Permission::UPDATE_VILLAGE->forRoleOrPermission(), only: ['show', 'update']),
    //     ];
    // }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, VillageService $villageService)
    {
        try {
            // $villages = $villageService->filter($request->all());
            $villages = Village::with('city')->lazy(100);
            return responseSuccess(new VillageCollection($villages));
        } catch (\Throwable $th) {
            Log::error('Villages show failed', ['error' => $th]);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVillageRequest $request, VillageService $villageService): JsonResponse
    {
        DB::beginTransaction();
        try {
            $village = $villageService->create($request->validated());
            DB::commit();

            return responseSuccess(new VillageResource($village));
        } catch (\Throwable $th) {
            Log::error('Village creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(Village $village)
    {
        try {
            if ($village->status !== VillageStatus::ACTIVE) {
                return responseError(__('message.record_not_active'), Response::HTTP_NOT_FOUND);
            }

            $village->load('city');

            return responseSuccess(new VillageResource($village));
        } catch (\Throwable $th) {
            Log::error('Village show failed', ['error' => $th]);
            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(StoreVillageRequest $request, VillageService $villageService, string $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $village = Village::findOrFail($id);
            $village = $villageService->update($village, $request->validated());
            DB::commit();

            return responseSuccess(new VillageResource($village));
        } catch (\Throwable $th) {
            Log::error('Village update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function getVillagesByCity($districtId, $cityId = null)
    {
        try {
            $villages = Village::where('status', VillageStatus::ACTIVE)
                ->whereHas('city', function ($query) use ($districtId, $cityId) {
                    $query->where('district_id', $districtId);

                    if ($cityId) {
                        $query->where('id', $cityId);
                    }
                })
                ->with('city')
                ->get();

            if ($villages->isEmpty()) {
                return responseError(__('message.no_villages_found'), Response::HTTP_NOT_FOUND);
            }

            return responseSuccess(VillageResource::collection($villages));
        } catch (\Throwable $th) {
            Log::error('Fetching villages by district/city failed', [
                'district_id' => $districtId,
                'city_id' => $cityId,
                'error' => $th
            ]);
            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
