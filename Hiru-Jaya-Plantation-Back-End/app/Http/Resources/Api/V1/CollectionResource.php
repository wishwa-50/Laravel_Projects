<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CollectionResource extends JsonResource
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
            'collector_name' => $this->collector_name,
            'collection_date' => $this->collection_date,
            'description' => $this->description,
            'amount' => $this->amount,
            'entered_by' => $this->enteredBy,
        ];



    }
}
