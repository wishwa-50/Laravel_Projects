<?php

namespace App\Services\Api\V1;

use App\Http\Resources\Api\V1\CollectionResource;
use App\Models\Api\V1\FarmerCollection;
use Illuminate\Support\Facades\Log;
use UdaraWeerasinghe\QueryFilter\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
class CollectionService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'number', 'operator' => 'like', 'type' => 'or', 'value' => $filter['number'] ?? null],
                // ['field' => 'nic', 'operator' => 'like', 'type' => 'or', 'value' => $filter['nic'] ?? null],
                // ['field' => 'locations.village.id', 'operator' => '=', 'value' => $filter['village_id'] ?? null],
            ];

            $query = FarmerCollection::with('collectionDetails');
            $filtererSErvice = new QueryFilter;

            $farmerCollection = $filtererSErvice->apply($query, $filters)->get();

            return $farmerCollection;
        } catch (\Throwable $th) {
            Log::error('Farmer filter failed', ['error' => $th]);
            throw $th;
        }
    }



    public function create(array $data): FarmerCollection
    {
        try {
            // Handle collection image upload
            if (!empty($data['image']) && $data['image'] instanceof UploadedFile) {
                $data['image'] = $data['image']->store('images/collections', 'public');
            }

            // Extract details before creating main collection
            $details = $data['collection_details'] ?? [];
            unset($data['collection_details']); // Remove to avoid mass-assignment issue

            // Create the collection
            $collection = FarmerCollection::create($data);

            // Create each collection detail
            foreach ($details as $detail) {
                if (!empty($detail['image'] && $data['image'] instanceof UploadedFile)) {
                    $detail['image'] = $detail['image']->store('images/collection_details', 'public');
                }

                $collection->collectionDetails()->create($detail);
            }

            return $collection->load('collectionDetails');

        } catch (\Throwable $th) {
            Log::error('Collection creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(FarmerCollection $collection, array $data): FarmerCollection
    {
        try {
            // Handle collection image update
            if (!empty($data['image'] && $data['image'] instanceof UploadedFile)) {
                $data['image'] = $data['image']->store('images/collections', 'public');
            }

            // Extract and remove nested details from main data
            $details = $data['collection_details'] ?? [];
            unset($data['collection_details']);

            // Update main collection
            $collection->update($data);

            // Optionally: delete old details before inserting new ones
            $collection->collectionDetails()->delete();

            // Re-insert updated collection details
            foreach ($details as $detail) {
                if (!empty($detail['image'] && $data['image'] instanceof UploadedFile)) {
                    $detail['image'] = $detail['image']->store('images/collection_details', 'public');
                }

                $collection->collectionDetails()->create($detail);
            }

            return $collection->load('collectionDetails');

        } catch (\Throwable $th) {
            Log::error('Collection update failed', ['error' => $th]);
            throw $th;
        }
    }
}
