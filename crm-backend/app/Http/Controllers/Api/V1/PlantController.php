<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\CustomerCollection;
use App\Models\Plant;
use App\Models\ProposalHasTrees;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\StorePlantRequest;
use App\Services\Api\V1\PlantService;
use App\Http\Resources\Api\V1\PlantResource;
use App\Http\Resources\Api\V1\PlantCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Str;
use Throwable;

class PlantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, PlantService $plantService)
    {
        try {
            $plants = $plantService->filter($request->all());

            return responseSuccess(new PlantCollection($plants->load('plant_state.province')));
        } catch (Throwable $th) {
            // dd($th);
            Log::error('Plants show failed', ['error' => $th]);

            return responseError(__('Plants not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePlantRequest $request, PlantService $plantService)
    {

        try {
            if($request->input('bulk')){
                $plantService->createBulk($request->validated());
                return responseSuccess('Bulk plants created successfully');
            }
            else{
                DB::beginTransaction();
                $plant = $plantService->create($request->validated());
                DB::commit();
                return responseSuccess(new PlantResource($plant));
            }

        } catch (Throwable $th) {
            dd($th);
            Log::error('Plant creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__(' Plant Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $plant = Plant::findOrFail($id);

            return responseSuccess(new PlantResource($plant));
        } catch (Throwable $th) {
            Log::error('Plant show failed', ['error' => $th]);

            return responseError(__('Plant not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StorePlantRequest $request, PlantService $plantService, string $id)
    {
        DB::beginTransaction();
        try {
            $plant = Plant::findOrFail($id);
            $plant = $plantService->update($plant, $request->validated());
            DB::commit();

            return responseSuccess(new PlantResource($plant));
        } catch (Throwable $th) {
            Log::error('Plant update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function delete_plant(PlantService $plantService, $id)
    {
        DB::beginTransaction();
        try {
            $plant = Plant::findOrFail($id);

            if ($plant->owned) {
                return responseError(__('Owned plants cannot be deleted'), Response::HTTP_BAD_REQUEST);
            }

            $plantService->delete($plant);
            DB::commit();

            return responseSuccess(__('Plant deleted successfully'));
        } catch (Throwable $th) {
            // dd($th);
            DB::rollBack();
            Log::error('Plant delete failed', ['error' => $th->getMessage()]);
            return responseError(__('Delete failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function owned_trees(PlantService $plantService)
    {
        try {
            $plants = $plantService->owned_trees();
            return responseSuccess(new PlantCollection($plants));
        } catch (Throwable $th) {
            Log::error('Owned tree fetch failes', ['error' => $th]);
            return responseError(__('Owned tree fetch failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function not_owned_trees(PlantService $plantService)
    {
        try {
            $plants = $plantService->not_owned_trees();
            return responseSuccess(new PlantCollection($plants));
        } catch (Throwable $th) {
            Log::error('not_owned_trees fetch failes', ['error' => $th]);
            return responseError(__('not_owned tree fetch failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function get_plant_owner(PlantService $plantService , String $id){
        try{
            $customer=$plantService->get_plant_owner($id);
            // dd($customer);
            return responseSuccess(new CustomerCollection($customer));
            // return responseSuccess(($customer));
        }
        catch(Throwable $th){
            // dd($th);
            Log::error('get_owner_failed');
            return responseError(__('Get owner failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function get_plants_by_owner(PlantService $plantService , String $id){
        try{
            $plants=$plantService->get_plants_by_owner($id);
            return responseSuccess(new PlantCollection($plants));
        }
        catch(Throwable $th){
            Log::error('get_plants_failed');
            return responseError(__('Get plants failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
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
