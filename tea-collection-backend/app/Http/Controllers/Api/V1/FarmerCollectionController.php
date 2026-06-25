<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\Permission;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\CollectionRequest;
use App\Http\Resources\Api\V1\CollectionResource;
use App\Http\Resources\Api\V1\FarmerCollectionResource;
use App\Http\Resources\Api\V1\FarmerCollectionsCollection;
use App\Models\Api\V1\FarmerCollection;
use App\Services\Api\V1\CollectionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
class FarmerCollectionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(Permission::CREATE_FARMER_COLLECTION->forRoleOrPermission(), only: ['store']),
            new Middleware(Permission::SHOW_FARMER_COLLECTION->forRoleOrPermission(), only: ['index', 'show']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, CollectionService $collectionService)
    {
        try {
            $collection = $collectionService->filter($request->all());

            return responseSuccess(new FarmerCollectionsCollection($collection));
        } catch (\Throwable $th) {
            Log::error('Collection show failed', ['error' => $th]);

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
    public function store(CollectionRequest $request, CollectionService $collectionService): JsonResponse
    {
        DB::beginTransaction();
        try {

            $collection = $collectionService->create($request->validated());
            DB::commit();

            return responseSuccess(new FarmerCollectionResource($collection->load('collectionDetails')));
        } catch (\Throwable $th) {
            Log::error('Collection creation failed', ['error' => $th]);
            DB::rollBack();

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(FarmerCollection $farmerCollection)
    {
        try {
            return responseSuccess(new FarmerCollectionResource($farmerCollection->load('collectionDetails','farmer_location.farmer')));
        } catch (\Throwable $th) {
            Log::error('Collection show failed', ['error' => $th]);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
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
    public function update(CollectionRequest  $request, CollectionService $collectionService, string $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $farmerCollection = FarmerCollection::findOrFail($id);
            $farmerCollection = $collectionService->update($farmerCollection, $request->validated());
            DB::commit();

            return responseSuccess(new FarmerCollectionResource($farmerCollection->load('collectionDetails')));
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
}
