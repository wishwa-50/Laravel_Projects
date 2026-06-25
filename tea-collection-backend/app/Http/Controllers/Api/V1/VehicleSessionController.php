<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreVehicleSessionRequest;
use App\Http\Resources\Api\V1\VehicleSessionCollection;
use App\Http\Resources\Api\V1\VehicleSessionResource;
use App\Services\Api\V1\VehicleSessionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class VehicleSessionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(Permission::CREATE_VEHICLE_SESSION->forRoleOrPermission(), only: ['store']),
            new Middleware(Permission::SHOW_VEHICLE_SESSION->forRoleOrPermission(), only: ['index', 'show']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, VehicleSessionService $vehicleSessionService)
    {
        try {
            $vehicleSessions = $vehicleSessionService->filter($request->all());

            return responseSuccess(new VehicleSessionCollection($vehicleSessions));
        } catch (\Throwable $th) {
            Log::error('Vehicle sessions show failed', ['error' => $th]);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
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
    public function store(StoreVehicleSessionRequest $request,VehicleSessionService $vehicleSessionService): JsonResponse
    {
        DB::beginTransaction();
        try {
            $vehicleSession =$vehicleSessionService->create($request->validated());
            DB::commit();

            return responseSuccess(new VehicleSessionResource($vehicleSession->load(['vehicle'])), Response::HTTP_CREATED);
        } catch (\Throwable $th) {
            Log::error('Vehicle sessions creation failed', ['error' => $th]);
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
    public function update(Request $request, string $id)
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
