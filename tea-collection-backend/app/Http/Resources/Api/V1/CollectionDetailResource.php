<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CollectionDetailResource extends JsonResource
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
            'weight' => $this->weight,
            'is_wet' => $this->is_wet,
            'wet_weight' => $this->wet_weight,
            'bags_count' => $this->bags_count,
            'bags_weight' => $this->bags_weight,
            'image' => $this->image,
        ];
    }
}
