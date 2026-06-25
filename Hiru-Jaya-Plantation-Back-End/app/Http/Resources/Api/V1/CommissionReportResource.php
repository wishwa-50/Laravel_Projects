<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommissionReportResource extends JsonResource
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
            'proposal' => $this->proposal,
            'customer' => $this->proposal->customer,
            'sales_person' => $this->sales_person_has_hierarchy->sales_person,
            'commission_amount' => $this->commission_amount
        ];



    }
}
