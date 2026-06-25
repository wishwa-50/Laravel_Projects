<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\FactoryStatus;
use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreFactoryRequest;
use App\Http\Resources\Api\V1\FactoryCollection;
use App\Http\Resources\Api\V1\FactoryResource;
use App\Models\Api\V1\Factory;
use App\Services\Api\V1\FactoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FactoryController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(Permission::CREATE_FACTORY->forRoleOrPermission(), only: ['store']),
            new Middleware(Permission::SHOW_FACTORY->forRoleOrPermission(), only: ['index', 'show']),
            new Middleware(Permission::UPDATE_FACTORY->forRoleOrPermission(), only: ['update']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, FactoryService $factoryService)
    {
        try {
            $factories = $factoryService->filter($request->all());

            return responseSuccess(new FactoryCollection($factories));
        } catch (\Throwable $th) {
            Log::error('Factories show failed', ['error' => $th]);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFactoryRequest $request, FactoryService $factoryService): JsonResponse
    {
        DB::beginTransaction();
        try {
            $factory = $factoryService->create($request->validated());
            DB::commit();

            return responseSuccess(new FactoryResource($factory));
        } catch (\Throwable $th) {
            Log::error('Factory creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Factory $factory)
    {
        try {
            if ($factory->status !== FactoryStatus::ACTIVE) {
                return responseError(__('message.record_not_active'), Response::HTTP_NOT_FOUND);
            }

            $factory->load('village.city');
            return responseSuccess(new FactoryResource($factory));
        } catch (\Throwable $th) {
            Log::error('Factory show failed', ['error' => $th]);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(StoreFactoryRequest $request, FactoryService $factoryService, string $id)
    {
        DB::beginTransaction();
        try {
            $factory = Factory::findOrFail($id);

            $factory = $factoryService->update($factory, $request->validated());
            DB::commit();
            return responseSuccess(new FactoryResource($factory));
        } catch (\Throwable $th) {
            Log::error('Factory update failed', ['error' => json_encode($th)]);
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
