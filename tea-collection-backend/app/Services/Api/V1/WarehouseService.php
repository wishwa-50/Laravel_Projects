<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\City;
use App\Models\Api\V1\Village;
use App\Models\Api\V1\Warehouse;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use UdaraWeerasinghe\QueryFilter\QueryFilter;

class WarehouseService
{
    public function filter(array $filter): Collection
    {
        try {

            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
                ['field' => 'village.id', 'operator' => '=', 'value' => $filter['village_id'] ?? null],
                ['field' => 'telephone', 'operator' => 'like', 'type' => 'or', 'value' => $filter['telephone'] ?? null],
                ['field' => 'address', 'operator' => 'like', 'type' => 'or', 'value' => $filter['address'] ?? null],
            ];

            $query = Warehouse::with('village')->active();
            $warehouseService = new QueryFilter;

            $warehouses = $warehouseService->apply($query, $filters)->get();

            return $warehouses;
        } catch (\Throwable $th) {
            Log::error('Warehouse filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): Warehouse
    {
        try {
            $warehous = Warehouse::create($data);

            return $warehous;
        } catch (\Throwable $th) {
            Log::error('Warehous creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(Warehouse $warehous, array $data): Warehouse
    {
        try {

            $warehous->update($data);
            $warehous = Warehouse::find($warehous->id);

            return $warehous;
        } catch (\Throwable $th) {
            Log::error('Warehouse update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(Warehouse $warehous): bool
    {
        try {
            return $warehous->delete();
        } catch (\Throwable $th) {
            Log::error('Warehouse deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}
