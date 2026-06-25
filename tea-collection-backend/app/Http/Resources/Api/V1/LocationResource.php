<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LocationResource extends JsonResource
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
            'acre' => $this->acre,
            'longitude' => $this->longitude,
            'latitude' => $this->latitude,
            'farmer_id' => $this->farmer_id,
            'village_id' => $this->village_id,
            'farmer' => new FarmerResource($this->whenLoaded('farmer')),
            'village' => new VillageResource($this->whenLoaded('village')),
        ];
    }
}
