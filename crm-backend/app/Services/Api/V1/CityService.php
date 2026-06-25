<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\City;
use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;


class CityService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
                ['field' => 'district.id', 'operator' => '=', 'value' => $filter['district_id'] ?? null],
            ];

            $query = City::with(relations: 'district')->active();
            $citiyService = new QueryFilter();

            $cities = $citiyService->apply($query, $filters)->get();

            return $cities;
        } catch (\Throwable $th) {
            Log::error('Cities filter failed', ['error' => $th]);
            throw $th;
        }
    }
}
