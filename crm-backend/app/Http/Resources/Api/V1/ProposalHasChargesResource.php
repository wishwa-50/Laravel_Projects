<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProposalHasChargesResource extends JsonResource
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
            'payment_type' => $this->payment_type,
            'total_amount' => $this->total_amount,
            'first_installment' => $this->first_installment,
            'settled_amount' => $this->settled_amount,
            'remaining_amount' => $this->total_amount - $this->settled_amount,
            'installment_number' => $this->installment_number,
            'payment_date' => $this->created_at,
            'next_due_date' => $this->next_due_date,
            'status' => $this->status,
        ];



    }
}
