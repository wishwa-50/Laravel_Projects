<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\GnDivision;
use App\Http\Resources\Api\V1\GnDivisionCollection;
use App\Http\Resources\Api\V1\GnDivisionResource;
use App\Http\Requests\Api\V1\StoreGnDivisionRequest;
use Illuminate\Http\Request;
use App\Services\Api\V1\GnDivisionService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

class GnDivisionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, GnDivisionService $gn_divisionService)
    {
        try {
            $gn_divisions = $gn_divisionService->filter($request->all());

            return responseSuccess(new GnDivisionCollection($gn_divisions));
        } catch (Throwable $th) {
            Log::error('Gn Divisions show failed', ['error' => $th]);

            return responseError(__('Gn Divisions not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGnDivisionRequest $request, GnDivisionService $gn_divisionService)
    {

        DB::beginTransaction();
        try {
            $gn_division = $gn_divisionService->create($request->validated());
            DB::commit();

            return responseSuccess(new GnDivisionResource($gn_division));
        } catch (Throwable $th) {
            dd($th);
            Log::error('GnDivision creation failed', ['error' => $th]);
            DB::rollBack();
            return responseError(__('GnDivision Creation failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $gn_division = GnDivision::findOrFail($id);

            return responseSuccess(new GnDivisionResource($gn_division));
        } catch (Throwable $th) {
            Log::error('GnDivision show failed', ['error' => $th]);

            return responseError(__('GnDivision not found'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreGnDivisionRequest $request, GnDivisionService $gn_divisionService, string $id)
    {

        DB::beginTransaction();
        try {
            $gn_division = GnDivision::findOrFail($id);
            $gn_division = $gn_divisionService->update($gn_division, $request->validated());
            DB::commit();

            return responseSuccess(new GnDivisionResource($gn_division));
        } catch (Throwable $th) {
            Log::error('GnDivision update failed', ['error' => json_encode($th)]);
            DB::rollBack();

            return responseError(__('Update failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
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
