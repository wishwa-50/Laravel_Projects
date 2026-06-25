<?php

namespace App\Http\Resources\Api\V1;

use App\Enums\VehicleSessionStatus;
use App\Enums\VehicleTypeStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VehicleSessionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'vehicle_id' => $this->vehicle_id,
            'vehicle_name' => $this->vehicle->name ?? null,
            'type' => $this->type,
            'start_at' => $this->start_at,
            'status' => $this->status ?? VehicleSessionStatus::ACTIVE,
        ];
    }
}
