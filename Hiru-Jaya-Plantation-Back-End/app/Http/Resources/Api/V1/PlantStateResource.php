<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlantStateResource extends JsonResource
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
            'province' => $this->province,
            'district' => $this->district,
            'gnd' => $this->gn_division,
            'expected_trees'=> $this->expected_trees,
            'latitude' => $this->latitude,
            'longitude'=> $this->longitude,

        ];



    }
}
