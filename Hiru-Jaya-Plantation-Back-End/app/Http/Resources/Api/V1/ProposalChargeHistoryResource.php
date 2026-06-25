<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProposalChargeHistoryResource extends JsonResource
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
            'charge' => $this->proposal_charge,
            'amount_paid' => $this->amount_paid,
            'payment_date' => $this->payment_date,
            'payment_method' => $this->payment_method,
            'cheque_details' => [
                'bank' => $this->bank,
                'cheque_number' => $this->cheque_number,
                'cheque_date' => $this->cheque_date,
            ],
            'installment_number' => $this->installment_number,
            'status' => $this->status,
            'remarks' => $this->remarks,
            'cash_register' => $this->cash_register,
            'next_due_date' => $this->next_due_date,
            'created_by' => $this->created_by,
        ];



    }
}
