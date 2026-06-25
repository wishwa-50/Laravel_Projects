<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\Permission;
use App\Enums\WarehouseStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreWarehouseRequest;
use App\Http\Resources\Api\V1\WarehouseCollection;
use App\Http\Resources\Api\V1\WarehouseResource;
use App\Models\Api\V1\Warehouse;
use App\Services\Api\V1\WarehouseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class WarehouseController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(Permission::CREATE_WAREHOUSE->forRoleOrPermission(), only: ['store']),
            new Middleware(Permission::SHOW_WAREHOUSE->forRoleOrPermission(), only: ['index', 'show']),
            new Middleware(Permission::UPDATE_WAREHOUSE->forRoleOrPermission(), only: ['show', 'update']),
        ];
    }
    /*
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, WarehouseService $warehouseService)
    {
        try {
            $warehouses = $warehouseService->filter($request->all());

            return responseSuccess(new WarehouseCollection($warehouses));
        } catch (\Throwable $th) {
            Log::error('Warehouses show failed', ['error' => $th]);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWarehouseRequest $request, WarehouseService $warehouseService): JsonResponse
    {
        DB::beginTransaction();
        try {
            $warehouse = $warehouseService->create($request->validated());
            DB::commit();

            return responseSuccess(new WarehouseResource($warehouse));
        } catch (\Throwable $th) {
            Log::error('Warehouse creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(Warehouse $warehouse)
    {
        try {
            if ($warehouse->status !== WarehouseStatus::ACTIVE) {
                return responseError(__('message.record_not_active'), Response::HTTP_NOT_FOUND);
            }

            $warehouse->load('village');
            return responseSuccess(new WarehouseResource($warehouse));
        } catch (\Throwable $th) {
            Log::error('Warehouse show failed', ['error' => $th]);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(StoreWarehouseRequest $request, WarehouseService $warehouseService ,string $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $warehouse = Warehouse::findOrFail($id);

            $warehouse = $warehouseService->update($warehouse, $request->validated());
            DB::commit();

            return responseSuccess(new WarehouseResource($warehouse));
        } catch (\Throwable $th) {
            Log::error('warehouse update failed', ['error' => json_encode($th)]);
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
}
