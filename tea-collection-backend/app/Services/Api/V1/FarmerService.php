<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\Farmer;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use UdaraWeerasinghe\QueryFilter\QueryFilter;

class FarmerService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'first_name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
                ['field' => 'nic', 'operator' => 'like', 'type' => 'or', 'value' => $filter['nic'] ?? null],
                ['field' => 'locations.village.id', 'operator' => '=', 'value' => $filter['village_id'] ?? null],
            ];

            $query = Farmer::with('locations');
            $filtererSErvice = new QueryFilter;

            $farmers = $filtererSErvice->apply($query, $filters)->get();

            return $farmers;
        } catch (\Throwable $th) {
            Log::error('Farmer filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): Farmer
    {
        try {
            if ($data['nic_copy']) {
                $data['nic_copy'] = $data['nic_copy']->store('images/farmer_nic', 'public');
            }
            $farmer = Farmer::create($data);
            foreach ($data['locations'] as $location) {
                $farmer->locations()->create($location);
            }

            return $farmer->load('locations');
        } catch (\Throwable $th) {
            Log::error('Farmer creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(Farmer $farmer, array $data): Farmer
    {
        try {
            if (isset($data['nic_copy'])) {
                $data['nic_copy'] = $data['nic_copy']->store('images/farmer_nic', 'public');
            }

            $farmer->update($data);

            // Delete only locations that are not linked to collections
            foreach ($farmer->locations as $location) {
                $isUsed = $location->collections()->exists();

                if (!$isUsed) {
                    $location->delete();
                }
            }

            // Recreate all (duplicates will be avoided if same data is sent)
            foreach ($data['locations'] as $locationData) {
                $farmer->locations()->create($locationData);
            }

            return $farmer->fresh()->load('locations');
        } catch (\Throwable $th) {
            Log::error('Farmer update failed', ['error' => json_encode($th)]);
            throw $th;
        }
    }
}
