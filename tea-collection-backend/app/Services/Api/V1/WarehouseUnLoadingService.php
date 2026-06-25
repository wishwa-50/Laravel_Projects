<?php

namespace App\Services\Api\V1;

use App\Enums\VehicleSessionStatus;
use App\Enums\VehicleStatus;
use App\Models\Api\V1\City;
use App\Models\Api\V1\FarmerCollection;
use App\Models\Api\V1\Vehicle;
use App\Models\Api\V1\VehicleSession;
use App\Models\Api\V1\Village;
use App\Models\Api\V1\Warehouse;
use App\Models\Api\V1\WarehouseUnLoading;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use UdaraWeerasinghe\QueryFilter\QueryFilter;

class WarehouseUnLoadingService
{
    // public function filter(array $filter): Collection
    // {
    //     try {

    //         $filters = [
    //             ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
    //             ['field' => 'village.id', 'operator' => '=', 'value' => $filter['village_id'] ?? null],
    //             ['field' => 'telephone', 'operator' => 'like', 'type' => 'or', 'value' => $filter['telephone'] ?? null],
    //             ['field' => 'address', 'operator' => 'like', 'type' => 'or', 'value' => $filter['address'] ?? null],
    //         ];

    //         $query = Warehouse::with('village')->active();
    //         $warehouseService = new QueryFilter;

    //         $warehouses = $warehouseService->apply($query, $filters)->get();

    //         return $warehouses;
    //     } catch (\Throwable $th) {
    //         Log::error('Warehouse filter failed', ['error' => $th]);
    //         throw $th;
    //     }
    // }

    public function create(array $data): WarehouseUnLoading
    {
        try {

            // Fetch collections for given vehicle session
            $farmerCollections = FarmerCollection::where('vehicle_session_id', $data['vehicle_session_id'])->get();
            // dd( $farmerCollections);
            // Totals
            $totalBags = $farmerCollections->sum('total_bags');
            $totalWeight = $farmerCollections->sum('total_weight');
            $totalWetWeight = $farmerCollections->sum('total_wet_weight');
            $totalBagWeight = $farmerCollections->sum('bag_weight');
            $maturedLeafWeight = $totalWeight - $totalWetWeight;
            $netWeight = $totalWeight - $totalBagWeight;
            // Create Warehouse Unloading
            $warehousUnloading = WarehouseUnLoading::create([
                'warehouse_id' => $data['warehouse_id'],
                'vehicle_session_id' => $data['vehicle_session_id'],
                'unloaded_at' => $data['unloaded_at'] ?? Carbon::now(),
                'bags_count' => $totalBags,
                'bags_weight' =>$totalBagWeight,
                'total_weight' => $totalWeight,
                'total_wet_weight' => $totalWetWeight,
                'matured_leaf_weight' => $maturedLeafWeight,
                'net_weight' => $netWeight,
            ]);

            if ($warehousUnloading) {
                tap(VehicleSession::find($data['vehicle_session_id']), function ($session) use ($data) {
                    $session->update([
                        'status' => VehicleSessionStatus::COMPLETED,
                        'end_at' => now(),
                        'end_mileage' => $data['end_mileage'] ?? 0,
                    ]);

                    optional(Vehicle::find($session->vehicle_id))->update([
                        'status' => VehicleStatus::AVAILABLE,
                    ]);
                });
            }

            
            return $warehousUnloading;
        } catch (\Throwable $th) {
            Log::error('Warehous creation failed', ['error' => $th]);
            throw $th;
        }
    }

    // public function update(Warehouse $warehous, array $data): Warehouse
    // {
    //     try {

    //         $warehous->update($data);
    //         $warehous = Warehouse::find($warehous->id);

    //         return $warehous;
    //     } catch (\Throwable $th) {
    //         Log::error('Warehouse update failed', ['error' => $th]);
    //         throw $th;
    //     }
    // }

}
