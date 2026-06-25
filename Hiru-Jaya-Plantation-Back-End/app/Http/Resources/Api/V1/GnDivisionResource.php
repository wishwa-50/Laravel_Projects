<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GnDivisionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
             return [
            'id'=>$this->id,
            'province_id' => $this->province_id,
            'district_id'=> $this->district_id,
            'gnd_name' => $this->gnd_name,
            'gnd_code' => $this->gnd_code,
            'province'=> $this->province,
            'district'=> $this->district,
        ];
    }
}
