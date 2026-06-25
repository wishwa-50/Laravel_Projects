<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\FarmerRequest;
use App\Http\Resources\Api\V1\FarmerCollection;
use App\Http\Resources\Api\V1\FarmerResource;
use App\Models\Api\V1\Farmer;
use App\Services\Api\V1\FarmerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FarmerController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(Permission::CREATE_FARMERS->forRoleOrPermission(), only: ['store']),
            new Middleware(Permission::SHOW_FARMERS->forRoleOrPermission(), only: ['index', 'show']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, FarmerService $farmerService)
    {
        try {
            $farmers = $farmerService->filter($request->all());

            return responseSuccess(new FarmerCollection($farmers->load('locations.collections')));
        } catch (\Throwable $th) {
            Log::error('Farmer show failed', ['error' => $th]);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FarmerRequest $request, FarmerService $farmerService): JsonResponse
    {
        DB::beginTransaction();
        try {
            $farmer = $farmerService->create($request->validated());
            DB::commit();

            return responseSuccess(new FarmerResource($farmer));
        } catch (\Throwable $th) {
            Log::error('Farmer creation failed', ['error' => $th]);
            DB::rollBack();

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $farmer = Farmer::with('locations')->find($id);

            if (!$farmer) {
                return responseError(__('message.farmer_not_found'), Response::HTTP_NOT_FOUND);
            }
            return responseSuccess(new FarmerResource($farmer->load('locations')));
        } catch (\Throwable $th) {
            Log::error('Farmer show failed', ['error' => $th]);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FarmerRequest $request, FarmerService $farmerService,string $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $farmer = Farmer::findOrFail($id); // safer than find()

            $validatedData = $request->validated();

            $farmer = $farmerService->update($farmer, $validatedData);

            DB::commit();

            return responseSuccess(new FarmerResource($farmer));
        } catch (\Throwable $th) {
            Log::error('Farmer update failed', ['error' => $th]);
            DB::rollBack();

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

}
