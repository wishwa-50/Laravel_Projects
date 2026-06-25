<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\Permission;
use App\Enums\VehicleSessionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreWarehouseUnLoadingRequest;
use App\Http\Requests\Api\V1\WarehouseUnLoadingDisplayRequest;
use App\Http\Requests\Api\V1\WarehouseUnLoadingReques;
use App\Http\Resources\Api\V1\WarehouseUnLoadingDisplayResource;
use App\Http\Resources\Api\V1\WarehouseUnLoadingResource;
use App\Models\Api\V1\FarmerCollection;
use App\Models\Api\V1\VehicleSession;
use App\Models\Api\V1\WarehouseUnLoading;
use App\Services\Api\V1\WarehouseUnLoadingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class WarehouseUnLoadingController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(Permission::CREATE_WAREHOUSE_UN_LOADING->forRoleOrPermission(), only: ['store', 'update']),
            new Middleware(Permission::SHOW_WAREHOUSE_UN_LOADING->forRoleOrPermission(), only: ['index', 'show']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */


    public function store(StoreWarehouseUnLoadingRequest $request, WarehouseUnLoadingService $warehouseUnLoadingService): JsonResponse
    {
        DB::beginTransaction();
        try {

            // Check if vehicle session is already unloaded
            if (WarehouseUnLoading::where('vehicle_session_id', $request->vehicle_session_id)->exists()) {
                return responseError(__('message.session_already_unloaded'), Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            $warehouseUnloading = $warehouseUnLoadingService->create($request->validated());
            DB::commit();

            return responseSuccess(new WarehouseUnLoadingResource($warehouseUnloading));
        } catch (\Throwable $th) {
            Log::error('Warehouse unloading creation failed', ['error' => $th]);
            DB::rollBack();

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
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
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update() {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Get unloading details by warehouse.
     */
    public function getUnloadingByWarehouse(WarehouseUnLoadingReques $request)
    {
        try {
            $warehouseId = $request->input('warehouse_id');
            $dateRange = $request->input('date_range'); // "2025/08/01-2025/08/31"

            [$fromDate, $toDate] = explode('-', $dateRange);

            // Validate date format
            $fromDate = trim($fromDate); // "2025/08/01"
            $toDate = trim($toDate);     // "2025/08/31"

            $unloadings = WarehouseUnLoading::where('warehouse_id', $warehouseId)
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->get();


            if ($unloadings->isEmpty()) {
                return responseError(__('message.no_unloading_found'), Response::HTTP_NOT_FOUND);
            }

            return responseSuccess([
                'bags_count' => $unloadings->sum('bags_count'),
                'bags_weight' => $unloadings->sum('bags_weight'),
                'total_wet_weight' => $unloadings->sum('total_wet_weight'),
                'matured_leaf_weight' => $unloadings->sum('matured_leaf_weight'),
                'total_weight' => $unloadings->sum('total_weight'),
                'net_weight' => $unloadings->sum('net_weight'),
                WarehouseUnLoadingResource::collection($unloadings)
            ]);
        } catch (\Throwable $th) {
            Log::error('Failed to retrieve unloadings by warehouse', ['error' => $th]);
            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Get unloading details by vehicle session.
     */
    public function getUnloadingByVehicleSession($vehicle_session_id): JsonResponse
    {
        try {

            $vehicleSession = VehicleSession::findOrFail($vehicle_session_id);

            if ($vehicleSession->status->value === VehicleSessionStatus::COMPLETED->value) {
                return responseError(__('message.vehicle_session_already_completed'), Response::HTTP_BAD_REQUEST);
            }

            $fc = FarmerCollection::where('vehicle_session_id', $vehicle_session_id)->get();

            if ($fc->isEmpty()) {
                return responseError(__('message.no_collections_found'), Response::HTTP_NOT_FOUND);
            }

            return responseSuccess(new WarehouseUnLoadingDisplayResource([
                'warehouse_id'         => null,
                'vehicle_session_id'   => $vehicle_session_id,
                'unloaded_at'          => null,
                'bags_count'           => $fc->sum('total_bags'),
                'bags_weight'          => $fc->sum('bag_weight'),
                'total_weight'         => $fc->sum('total_weight'),
                'total_wet_weight'     => $fc->sum('total_wet_weight'),
                'matured_leaf_weight'  => $fc->sum('total_weight') - $fc->sum('total_wet_weight'),
                'net_weight'           => $fc->sum('total_weight') - $fc->sum('bag_weight'),
            ]));
        } catch (\Throwable $th) {
            Log::error('Failed to retrieve unloading by vehicle session', ['error' => $th]);
            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
