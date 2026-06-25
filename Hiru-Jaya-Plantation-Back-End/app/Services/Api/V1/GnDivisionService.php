<?php

namespace App\Services\Api\V1;

use App\Models\GnDivision;


use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class GnDivisionService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = GnDivision::query();
            $gn_divisionService = new QueryFilter();
            $gn_divisions = $gn_divisionService->apply($query, $filters)->get();

            return $gn_divisions;
        } catch (\Throwable $th) {
            Log::error('gn_divisions filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data, $photo = null): GnDivision
    {

        try {

            $gn_division = new GnDivision();
            $gn_division->province_id = $data['province_id'];
            $gn_division->district_id = $data['district_id'];
            $gn_division->district_id = $data['district_id'];
            $gn_division->gnd_name = $data['gnd_name'];
            $gn_division->gnd_code = $data['gnd_code'];
            $gn_division->save();

            return $gn_division;
        } catch (\Throwable $th) {
            Log::error('GnDivision creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(GnDivision $gn_division, array $data): GnDivision
    {
        try {

            $gn_division->update($data);
            $gn_division = GnDivision::find($gn_division->id);

            return $gn_division;
        } catch (\Throwable $th) {
            Log::error('GnDivision update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(GnDivision $gn_division): bool
    {
        try {
            return $gn_division->delete();
        } catch (\Throwable $th) {
            Log::error('GnDivision deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}
