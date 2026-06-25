<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SalesPersonResource extends JsonResource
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
            "sales_code" => $this->sales_code,
            'title' => $this->title,
            'full_name' => $this->full_name,
            'name_with_initials' => $this->name_with_initials,
            'nic' => $this->nic,
            'passport' => $this->passport,
            'mobile_no' => $this->mobile_no,
            'landline' => $this->landline,
            'email' => $this->email,
            'permanent_address' => $this->permanent_address,
            'residential_address' => $this->residential_address,
            'branch'=>$this->branch,
            'reporting_sales_person' => $this->reports_to?->sales_person,
            'commision_method' => $this->commision_method,
            'commision_rate' => $this->commision_rate,
            'commision_price' => $this->commision_price,
            'Remark' => $this->Remark,
            'sales_person_photo' => $this->sales_person_photo,
            'nic_front_photo'=>$this->nic_front_photo,
            'nic_back_photo'=>$this->nic_back_photo,
            'status' => $this->status,


        ];



    }
}
