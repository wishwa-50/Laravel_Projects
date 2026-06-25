<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WarehouseResource extends JsonResource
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
            'name' => $this->name,
            'address' => $this->address,
            'village' => $this->village,
            'telephone' => $this->telephone,
            'status' => $this->status,
            'village_id' => $this->village_id,
            'village' => new VillageResource($this->whenLoaded('village')),
        ];
    }
}
