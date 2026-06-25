<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\City;
use App\Models\Api\V1\Village;

use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;


class VillageService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
                ['field' => 'city.id', 'operator' => '=', 'value' => $filter['city_id'] ?? null],
            ];

            $query = Village::with('city')->active();
            $villageService = new QueryFilter();

            $villages = $villageService->apply($query, $filters)->get();

            return $villages;
        } catch (\Throwable $th) {
            Log::error('Villages filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): Village
    {
        try {
            $village = Village::create($data);

            return $village->load('city');
        } catch (\Throwable $th) {
            Log::error('Village creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(Village $village, array $data): Village
    {
        try {

            $village->update($data);
            $village = Village::find($village->id);

            return $village;
        } catch (\Throwable $th) {
            Log::error('Village update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(Village $village): bool
    {
        try {
            return $village->delete();
        } catch (\Throwable $th) {
            Log::error('Village deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}
