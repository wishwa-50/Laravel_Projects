<?php

namespace App\Services\Api\V1;

use App\Models\SalesPersonHasHierarchy;


use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class SalesPersonHasHierarchyService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = SalesPersonHasHierarchy::query();
            $salesPersonHasHierarchyService = new QueryFilter();
            $banks = $salesPersonHasHierarchyService->apply($query, $filters)->get();

            return $banks;
        } catch (\Throwable $th) {
            Log::error('banks filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): SalesPersonHasHierarchy
    {

        try {
            $salesPersonHasHierarchy = new SalesPersonHasHierarchy();
            $salesPersonHasHierarchy->sales_person_id = $data['sales_person_id'];
            $salesPersonHasHierarchy->heirarchy_id = $data['heirarchy_id'];
            $salesPersonHasHierarchy->branch_id = $data['branch_id'];
            $salesPersonHasHierarchy->save();
            return $salesPersonHasHierarchy;
        } catch (\Throwable $th) {
            Log::error('SalesPersonHasHierarchy creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(SalesPersonHasHierarchy $salesPersonHasHierarchy, array $data): SalesPersonHasHierarchy
    {
        try {
            $updateData = [
            'sales_person_id' => $data['sales_person_id'] ?? $salesPersonHasHierarchy->sales_person_id,
        ];

            $salesPersonHasHierarchy->update($updateData);
            $salesPersonHasHierarchy = SalesPersonHasHierarchy::find($salesPersonHasHierarchy->id);

            return $salesPersonHasHierarchy;
        } catch (\Throwable $th) {
            Log::error('SalesPersonHasHierarchy update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(SalesPersonHasHierarchy $salesPersonHasHierarchy): bool
    {
        try {
            return $salesPersonHasHierarchy->delete();
        } catch (\Throwable $th) {
            Log::error('SalesPersonHasHierarchy deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}
