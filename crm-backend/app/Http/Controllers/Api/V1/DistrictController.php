<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\DistrictStatus;
use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\DistrictCollection;
use App\Http\Resources\Api\V1\DistrictResource;
use App\Models\Api\V1\District;
use App\Services\Api\V1\DistrictService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Log;

class DistrictController extends Controller
{
    // public static function middleware(): array
    // {
    //     return [
    //         new Middleware(Permission::CREATE_DISTRIC->forRoleOrPermission(), only: ['store']),
    //         new Middleware(Permission::SHOW_DISTRIC->forRoleOrPermission(), only: ['index', 'show']),
    //     ];
    // }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, DistrictService $districtService)
    {
        try {
            $districs = $districtService->filter($request->all());
            return responseSuccess(new DistrictCollection($districs));
        } catch (\Throwable $th) {
            Log::error('Districs show failed', ['error' => $th]);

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
    public function show(District $district)
    {
        try {

            if ($district->status !== DistrictStatus::ACTIVE) {
                return responseError(__('message.record_not_active'), Response::HTTP_NOT_FOUND);
            }

            $district->load('province');

            return responseSuccess(new DistrictResource($district));
        } catch (\Throwable $th) {
            Log::error('District show failed', ['error' => $th]);

            return responseError(__('message.server_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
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

    public function get_by_province($id){
        $province_id = $id;
        $districts=District::with('province')
                  ->where('province_id',$province_id)
                  ->get();

        return responseSuccess(new DistrictCollection($districts));

    }
}
