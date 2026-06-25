<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FarmerCollectionResource extends JsonResource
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
            'farmer_id' => $this->farmer_location->farmer?->id ?? null,
            'farmer_code' => $this->farmer_location->farmer?->code ?? null,
            'farmer_name' => $this->farmer_location?->farmer?->first_name . ' ' . $this->farmer_location?->farmer?->last_name ?? null,
            'farmer_location_id' => $this->farmer_location_id,
            'vehicle_session_id' => $this->vehicle_session_id,
            'number' => $this->number,
            'total_bags' => $this->total_bags,
            'total_weight' => $this->total_weight,
            'total_wet_weight' => $this->total_wet_weight,
            'total_wet_bags' => $this->total_wet_bags,
            'bag_weight' => $this->bag_weight,
            'date_time' => $this->date_time,
            'image' => $this->image,
            'collection_details' => CollectionDetailResource::collection($this->whenLoaded('collectionDetails')),
        ];
    }
}
