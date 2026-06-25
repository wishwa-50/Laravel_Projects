<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CashRegisterResource extends JsonResource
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
            'cash_in_hand' => $this->cash_in_hand,
            'user' => $this->user,
            'branch' => $this->branch,
            'date' => $this->date,
            'closing_blance' => $this->closing_blance,
            'status' => $this->status,
            'cashier' => $this->cashier,
            'cheque_in_hand' => $this->cheque_in_hand,
            'cheque_closing_balance' => $this->cheque_closing_balance
        ];



    }
}
