<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChequeBankResource extends JsonResource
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
            'branch' => $this->branch,
            'cashier' => $this->cashier,
            'cheque_in_hand' => $this->cheque_in_hand,
            'cheque_bank' => $this->cheque_bank,
            'banked_time' => $this->banked_time,
            'ref_no' => $this->ref_no,
            'cash_register' => $this->cash_register,
        ];



    }
}
