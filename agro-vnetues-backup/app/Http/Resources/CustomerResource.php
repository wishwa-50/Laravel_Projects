<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request)
    {
        return [
            'branch_name' => $this->customer->branch->name ?? '',
            'center_name' => $this->customer->family_details[0]->center->center_name ?? '',
            'province_name' => $this->customer->province->province ?? '',
            'district_name' => $this->customer->district->district_name ?? '',
            'city_name' => $this->customer->city ?? '',
            'postal_code' => $this->customer->postal_code,
            'g_s_division_name' => $this->customer->gsd->gnd_name ?? '',
            'title' => $this->customer->title->title ?? '',
            'code' => $this->customer->code,
            'nic' => $this->customer->nic,
            'full_name' => $this->customer->full_name,
            'name_with_initial' => $this->customer->name_with_initial,
            'gender' => $this->customer->gender,
            'dob' => $this->customer->dob,
            'religion' => $this->customer->religion,
            'nationality' => $this->customer->nationality,
            'permanent_address' => $this->customer->permanent_address,
            'residential_address' => $this->customer->residential,
            'marital_status' => $this->customer->marital_status,
            'mobile_no' => $this->customer->mobile_no,
            'land_line' => $this->customer->land_line,
            'status' => $this->customer->status,
            'joining_fee' => $this->customer->joining_fee,
            'joining_date' => $this->customer->joining_date,
        ];
    }
}
