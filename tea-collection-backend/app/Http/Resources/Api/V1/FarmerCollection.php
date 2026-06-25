<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Resources\Json\ResourceCollection;

class FarmerCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return $this->collection->map(function ($farmer) use ($request) {

            $data = (new FarmerResource($farmer))->toArray($request);


            $data['latest_collection'] = $farmer->locations
                ->flatMap->collections
                ->sortByDesc('id')
                ->first();

            return $data;
        });
    }
}
