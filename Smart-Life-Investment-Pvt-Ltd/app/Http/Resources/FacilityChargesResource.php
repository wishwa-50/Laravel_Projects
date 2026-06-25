<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FacilityChargesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'Facility Code' => $this->facility_code,
            'customer Code' => $this->facility->customer->code,
            'Customer Name' => $this->facility->customer->name_with_initial,
            'Customer NIC' => $this->facility->customer->nic,
            'Date' => Carbon::parse($this->created_at)->format('Y-m-d')?? '-',
            'Facility Amount' => $this->facility->facility_amount,
            'Charges Type' => $this->charges_type,
            'Charge Amount' => $this->charge_amount,
            'Payment Amount' => $this->payment_amount,
            'Balance Amount' => $this->balance_amount ?? 0,
            'Payment Type' => $this->payment_type,
            'Receipt No' => $this->receipt_no,
            'Status' => $this->status,
            'Remark' => $this->remark,
        ];
    }
}
