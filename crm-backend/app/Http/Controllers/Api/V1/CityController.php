<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\CityStatus;
use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\CityCollection;
use App\Http\Resources\Api\V1\CityResource;
use App\Models\Api\V1\City;
use App\Services\Api\V1\CityService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;

class CityController  extends Controller
{
    // public static function middleware(): array
    // {
    //     return [
    //         new Middleware(Permission::CREATE_CITY->forRoleOrPermission(), only: ['store']),
    //         new Middleware(Permission::SHOW_CITIES->forRoleOrPermission(), only: ['index', 'show']),
    //     ];
    // }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request , CityService $cityService)
    {
        try {
            $cities = $cityService->filter($request->all());

            return responseSuccess(new CityCollection($cities));
        } catch (\Throwable $th) {
            Log::error('cities show failed', ['error' => $th]);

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
    public function show(City $city)
    {
        try {
            if ($city->status !== CityStatus::ACTIVE) {
                return responseError(__('message.record_not_active'), Response::HTTP_NOT_FOUND);
            }
            $city->load('district');

            return responseSuccess(new CityResource($city));
        } catch (\Throwable $th) {
            Log::error('City show failed', ['error' => $th]);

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

    public function get_by_district($id){
        $district_id = $id;
        $cities = City::with('district')
                            ->where('district_id',$district_id)
                            ->get();
        return responseSuccess(new CityCollection($cities));
    }
}
