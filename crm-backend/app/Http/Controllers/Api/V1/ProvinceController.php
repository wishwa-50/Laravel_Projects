<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\Permission;
use App\Enums\ProvincesStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ProvinceCollection;
use App\Http\Resources\Api\V1\ProvinceResource;
use App\Models\Api\V1\Province;
use App\Services\Api\V1\ProvinceService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Log;

class ProvinceController extends Controller
{
    // public static function middleware(): array
    // {
    //     return [
    //         new Middleware(Permission::CREATE_PROVINCE->forRoleOrPermission(), only: ['store']),
    //         new Middleware(Permission::SHOW_PROVINCE->forRoleOrPermission(), only: ['index', 'show']),
    //     ];
    // }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, ProvinceService $provinceService)
    {
        try {
            $provinces = $provinceService->filter($request->all());


            return responseSuccess(new ProvinceCollection($provinces));
        } catch (\Throwable $th) {
            dd($th);
            Log::error('Province show failed', ['error' => $th]);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Province $province)
    {
        try {
            if ($province->status !== ProvincesStatus::ACTIVE) {
                return responseError(__('message.record_not_active'), Response::HTTP_NOT_FOUND);
            }

            $province->load('districts');

            return responseSuccess(new ProvinceResource($province));
        } catch (\Throwable $th) {
            Log::error('Province show failed', ['error' => $th]);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Province $province)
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
