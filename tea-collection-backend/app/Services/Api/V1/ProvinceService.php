<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\Farmer;
use App\Models\Api\V1\Province;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use UdaraWeerasinghe\QueryFilter\QueryFilter;

class ProvinceService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = Province::with('districts')->active();
            $filtererService = new QueryFilter;

            $provinces = $filtererService->apply($query, $filters)->get();

            return $provinces;
        } catch (\Throwable $th) {
            Log::error('Province filter failed', ['error' => $th]);
            throw $th;
        }
    }
}
