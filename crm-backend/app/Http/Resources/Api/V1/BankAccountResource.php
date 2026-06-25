<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BankAccountResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
             return [
            'account_number' => $this->account_number,
            'bank' => $this->bank,
            'bank_branch' => $this->bankBranch,
            'account_type' => $this->account_type,
        ];



    }
}
