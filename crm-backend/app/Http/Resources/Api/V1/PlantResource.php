<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlantResource extends JsonResource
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
            'plant_code' => $this->plant_code,
            'plant_type' => $this->plant_type,
            'plant_state' => $this->plant_state,
            'remark' => $this->remark,
            'owned' => $this->owned,
        ];



    }
}
