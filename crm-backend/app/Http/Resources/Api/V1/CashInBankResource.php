<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CashInBankResource extends JsonResource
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
            'bank' => $this->bank,
            'bank_account' => $this->bank_account,
            'cash_in_hand' => $this->cash_in_hand,
            'cash_banked' => $this->cash_banked,
            'banked_time' => $this->banked_time,
            'ref_no' => $this->ref_no,
            'cash_register_id' => $this->cash_register_id,

        ];



    }
}
