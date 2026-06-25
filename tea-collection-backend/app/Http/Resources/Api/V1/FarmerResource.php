<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FarmerResource extends JsonResource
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
            'code' => $this->code,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'nic' => $this->nic,
            'mobile' => $this->mobile,
            'email' => $this->email,
            'payment_method' => $this->payment_method,
            'nic_copy' => $this->nic_copy,
            'status' => $this->status,
            'locations' => new LocationCollection($this->whenLoaded('locations')),
        ];
    }
}
