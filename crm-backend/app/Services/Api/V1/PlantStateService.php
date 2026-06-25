<?php

namespace App\Services\Api\V1;

use App\Models\PlantState;


use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class PlantStateService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = PlantState::query();
            $plantStateService = new QueryFilter();
            $plantStates = $plantStateService->apply($query, $filters)->get();

            return $plantStates;
        } catch (\Throwable $th) {
            Log::error('plantStates filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): PlantState
    {

        try {
            $plantState = new PlantState();
            $plantState->name = $data['name'];
            $plantState->address = $data['address'];
            $plantState->province_id = $data['province_id'];
            $plantState->district_id = $data['district_id'];
            $plantState->gnd = $data['gnd'];
            $plantState->expected_trees = $data['expected_trees'];
            $plantState->latitude = $data['latitude'];
            $plantState->longitude = $data['longitude'];
            $plantState->save();
            return $plantState;
        } catch (\Throwable $th) {
            // dd($th);
            Log::error('PlantState creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(PlantState $plantState, array $data): PlantState
    {
        try {

            $plantState->update($data);
            $plantState = PlantState::find($plantState->id);

            return $plantState;
        } catch (\Throwable $th) {
            Log::error('PlantState update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(PlantState $plantState): bool
    {
        try {
            return $plantState->delete();
        } catch (\Throwable $th) {
            Log::error('PlantState deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}
