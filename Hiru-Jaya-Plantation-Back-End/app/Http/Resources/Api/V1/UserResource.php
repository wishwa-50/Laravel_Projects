<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        if($this->roles->pluck('name')->contains('Super Admin')){
             return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'mobile_no' => $this->mobile_no,
            'nic' => $this->nic,
            'address' => $this->address,
            'branch' => $this->branch,
            'status' => $this->status,
            'photo' => $this->photo,
            'token' => $this->token,
            'role' => $this->roles->pluck('name'),
            'role_id' => $this->roles->pluck('id'),
            'permissions' => $this->getAllPermissions()->pluck('name'),  //remove if required

        ];
        }else{
             return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'mobile_no' => $this->mobile_no,
            'nic' => $this->nic,
            'address' => $this->address,
            'branch' => $this->branch,
            'status' => $this->status,
            'photo' => $this->photo,
            'token' => $this->token,
            'role' => $this->roles->pluck('name'),
            'role_id' => $this->roles->pluck('id'),
            'permissions' => $this->getAllPermissions()->pluck('name'),
        ];
        }


    }
}
