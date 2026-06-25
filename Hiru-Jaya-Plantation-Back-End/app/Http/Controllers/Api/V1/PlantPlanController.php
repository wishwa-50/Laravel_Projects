<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\PlantPlan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class PlantPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       return PlantPlan::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store()
    {
       //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       //
    }

    /**
     * Update the specified resource in storage.
     */
    //update prices
    public function update(Request $request, string $id)
    {
        DB::beginTransaction();
    try {
        $plant_plan = PlantPlan::findOrFail($id);

        $validated = $request->validate([
            'price_per_plant' => 'required|decimal:2|min:0',
        ]);

        $plant_plan->update([
            'price_per_plant' => $validated['price_per_plant'],
        ]);

        DB::commit();

        return responseSuccess('Price updated successfully');
    } catch (Throwable $th) {
        // dd($th);
        Log::error('PlantPlan update failed', ['error' => $th->getMessage()]);
        DB::rollBack();

        return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
    }
    }

    public function delete_bank(){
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
