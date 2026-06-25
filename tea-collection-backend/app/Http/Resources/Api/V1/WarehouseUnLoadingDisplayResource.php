<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WarehouseUnLoadingDisplayResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'warehouse_id'        => $this['warehouse_id'],
            'vehicle_session_id'  => $this['vehicle_session_id'],
            'unloaded_at'         => $this['unloaded_at'],
            'bags_count'          => (int) $this['bags_count'],
            'bags_weight'         => (float) $this['bags_weight'],
            'total_weight'        => (float) $this['total_weight'],
            'total_wet_weight'    => (float) $this['total_wet_weight'],
            'matured_leaf_weight' => (float) $this['matured_leaf_weight'],
            'net_weight'          => (float) $this['net_weight'],
        ];
    }
}
