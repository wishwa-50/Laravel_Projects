<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentCollectionChequeResource extends JsonResource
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
            'payment' => $this->payment,
            'bank' => $this->bank,
            'cheque_number' => $this->cheque_number,
            'cheque_date' => $this->cheque_date,
            'amount' => $this->amount,
            'status' => $this->status,
        ];



    }
}
