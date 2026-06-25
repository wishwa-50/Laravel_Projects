<?php

namespace App\Services\Api\V1;

use App\Enums\VehicleSessionStatus;
use App\Enums\VehicleStatus;
use App\Models\Api\V1\City;
use App\Models\Api\V1\VehicleSession;
use App\Models\Api\V1\Village;
use App\Models\Api\V1\Warehouse;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use UdaraWeerasinghe\QueryFilter\QueryFilter;

class VehicleSessionService
{
    public function filter(array $filter): Collection
    {
        try {

            $filters = [
                ['field' => 'type', 'operator' => 'like', 'type' => 'or', 'value' => $filter['type'] ?? null],
                // ['field' => 'user.id', 'operator' => '=', 'value' => $filter['user_id'] ?? null],
                // ['field' => 'vehicle.id', 'operator' => '=', 'value' => $filter['vehicle_id'] ?? null],
            ];

            $query = VehicleSession::with('user','vehicle');
            $vehicleSessionService = new QueryFilter;

            $sessions = $vehicleSessionService->apply($query, $filters)->get();

            return $sessions;
        } catch (\Throwable $th) {
            Log::error('Vehicle session filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): VehicleSession
    {
        try {
            $session = VehicleSession::create($data);
            if( $session){
                $vehicle = $session->vehicle;
                $vehicle->status = VehicleStatus::BOOKED;
                $vehicle->update();
            }
            return $session;
        } catch (\Throwable $th) {
            Log::error('Vehicle session creation failed', ['error' => $th]);
            throw $th;
        }
    }

}
