<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\District;
use App\Models\Api\V1\Farmer;
use App\Models\Api\V1\Province;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use UdaraWeerasinghe\QueryFilter\QueryFilter;

class DistrictService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
                ['field' => 'province.id', 'operator' => '=', 'value' => $filter['province_id'] ?? null],
            ];

            $query = District::with('province')->active();
            $filtererService = new QueryFilter;
            $districts = $filtererService->apply($query, $filters)->get();

            return $districts;
        } catch (\Throwable $th) {
            Log::error('Districts filter failed', ['error' => $th]);
            throw $th;
        }
    }
}
