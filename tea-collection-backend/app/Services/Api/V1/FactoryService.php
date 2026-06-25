<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\Factory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use UdaraWeerasinghe\QueryFilter\QueryFilter;

class FactoryService
{
    public function filter(array $filter): Collection
    {
        try {

            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
                ['field' => 'telephone', 'operator' => 'like', 'type' => 'or', 'value' => $filter['telephone'] ?? null],
                ['field' => 'address', 'operator' => 'like', 'type' => 'or', 'value' => $filter['address'] ?? null],
                ['field' => 'contact_person', 'operator' => '=', 'value' => $filter['contact_person'] ?? null],
                ['field' => 'village.id', 'operator' => '=', 'value' => $filter['village_id'] ?? null],
            ];

            $query = Factory::with('village')->active();
            $factoryService = new QueryFilter;

            $factories = $factoryService->apply($query, $filters)->get();

            return $factories;
        } catch (\Throwable $th) {
            Log::error('Factory filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): Factory
    {
        try {
            $factory = Factory::create($data);

            return $factory;
        } catch (\Throwable $th) {
            Log::error('Factory creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(Factory $factory, array $data): Factory
    {
        try {

            $factory->update($data);
            $factory = Factory::find($factory->id);

            return $factory;
        } catch (\Throwable $th) {
            Log::error('Factory update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(Factory $factory): bool
    {
        try {
            return $factory->delete();
        } catch (\Throwable $th) {
            Log::error('Factory deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}
