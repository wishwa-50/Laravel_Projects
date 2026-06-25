<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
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
            'province' => $this->province,
            'district' => $this->district,
            'gnd' => $this->gn_division,
            'branch'=>$this->branch,
            'remark' => $this->remark,
            'customer_photo' => $this->customer_photo,
            'nic_front_photo'=>$this->nic_front_photo,
            'nic_back_photo'=>$this->nic_back_photo,
        ];



    }
}
