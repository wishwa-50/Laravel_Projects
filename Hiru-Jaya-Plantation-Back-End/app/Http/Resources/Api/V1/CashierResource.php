<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CashierResource extends JsonResource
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
            'name' => $this->name,
            'code' => $this->code,
            'branch' => $this->branch,
            'gl_account' => $this->gl_account,
            'status' => $this->status,
            'current_balance' => $this->current_balance,
            'created_by' => $this->created_by,
            'assigned_users' => $this->users
        ];



    }
}
