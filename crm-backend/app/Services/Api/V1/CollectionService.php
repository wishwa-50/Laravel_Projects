<?php

namespace App\Services\Api\V1;

use App\Models\CollectionTMP;


use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class CollectionService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = CollectionTMP::query();
            $collectionService = new QueryFilter();

            $query = $collectionService->apply($query, $filters);

            if (!auth()->user()->hasRole('Super Admin')) {
                $query->where('entered_by', auth()->id());
            }

            return $query->get();

        } catch (\Throwable $th) {
            Log::error('collections filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): CollectionTMP
    {

        try {
            $collection = new CollectionTMP();
            $collection->collector_name = $data['collector_name'];
            $collection->collection_date = $data['collection_date'];
            $collection->description = $data['description'];
            $collection->amount = $data['amount'];
            $collection->entered_by = $data['entered_by'];
            $collection->save();
            return $collection;
        } catch (\Throwable $th) {
            Log::error('CollectionTMP creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(CollectionTMP $collection, array $data): CollectionTMP
    {
        try {

            $collection->update($data);
            $collection = CollectionTMP::find($collection->id);

            return $collection;
        } catch (\Throwable $th) {
            Log::error('CollectionTMP update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(CollectionTMP $collection): bool
    {
        try {
            return $collection->delete();
        } catch (\Throwable $th) {
            Log::error('CollectionTMP deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}
