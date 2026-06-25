<?php

namespace App\Services\Api\V1;

use App\Models\Plant;


use App\Models\PlantBulk;
use App\Models\ProposalHasTrees;
use App\Services\FilterService\QueryFilter;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class PlantService
{
    public function filter(array $filter): LengthAwarePaginator
    {
        try {
            $query = Plant::query();

            if (!empty($filter['plant_code']) && $filter['plant_code'] !== 'undefined') {
                $query->where('plant_code', 'like', $filter['plant_code'] . '%');
            }

            $plants = $query->paginate($filter['per_page'] ?? 50);

            return $plants;
        } catch (\Throwable $th) {
            Log::error('Plant filter failed', ['error' => $th->getMessage()]);
            throw $th;
        }
    }

    public function create(array $data): Plant
    {

        try {
            $plant = new Plant();
            $plant->name = $data['name'];
            $plant->plant_code = $data['plant_code'];
            $plant->plant_type_id = $data['plant_type_id'];
            $plant->plant_state_id = $data['plant_state_id'];
            $plant->remark = $data['remark'];

            $plant->save();
            return $plant;

        } catch (\Throwable $th) {
            Log::error('Plant creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function createBulk(array $data)
    {
        try {
            DB::beginTransaction();

            $bulk = PlantBulk::create([
                'name_prefix' => $data['name'],
                'count' => $data['bulk']
            ]);

            DB::statement('CALL sp_store_plants_bulk(?, ?, ?, ?, ?, ?, ?)', [
                $data['name'],
                $data['plant_type_id'],
                $data['plant_state_id'],
                $bulk->id,
                $data['remark'],
                $data['bulk'],
                $data['starting_code']
            ]);

            DB::commit();

        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Plant creation failed', ['error' => $th]);
            throw $th;
        }
    }


    public function update(Plant $plant, array $data): Plant
    {
        try {

            $plant->update($data);
            $plant = Plant::find($plant->id);

            return $plant;
        } catch (\Throwable $th) {
            Log::error('Plant update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(Plant $plant): bool
    {
        try {
            return $plant->delete();
        } catch (\Throwable $th) {
            Log::error('Plant deletion failed', ['error' => $th]);
            throw $th;
        }
    }

    public function owned_trees(): Collection
    {
        $plants = Plant::where('owned', 1)->get();
        return $plants;
    }

    public function not_owned_trees(): Collection
    {
        $plants = Plant::where('owned', 0)->get();
        return $plants;
    }

    public function get_plant_owner(string $id)
    {
        // ProposalHasTrees::where('plant_id',$id)->with('proposal')->get();
        $customer = ProposalHasTrees::where('plant_id', $id)->with('proposal.customer')->get()->pluck('proposal.customer');
        return $customer;
    }

    public function get_plants_by_owner(string $id)
    {
        $plants = Plant::whereHas('proposalHasTrees.proposal', function ($query) use ($id) {
            $query->where('customer_id', $id);
        })->get();
        return $plants;
    }
}
