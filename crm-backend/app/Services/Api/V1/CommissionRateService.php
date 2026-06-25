<?php

namespace App\Services\Api\V1;

use App\Models\CommissionRate;


use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class CommissionRateService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = CommissionRate::query();
            $comissionRateService = new QueryFilter();
            $comissionRates = $comissionRateService->apply($query, $filters)->get();

            return $comissionRates;
        } catch (\Throwable $th) {
            Log::error('comissionRates filter failed', ['error' => $th]);
            throw $th;
        }
    }

    // public function create(array $data): CommissionRate
    // {


    // }

    public function update(CommissionRate $comissionRate, array $data): CommissionRate
    {
        try {

            $comissionRate->update($data);
            $comissionRate = CommissionRate::find($comissionRate->id);

            return $comissionRate;
        } catch (\Throwable $th) {
            Log::error('CommissionRate update failed', ['error' => $th]);
            throw $th;
        }
    }
    // public function delete(CommissionRate $comissionRate): bool
    // {
    //     try {
    //         return $comissionRate->delete();
    //     } catch (\Throwable $th) {
    //         Log::error('CommissionRate deletion failed', ['error' => $th]);
    //         throw $th;
    //     }
    // }
}
