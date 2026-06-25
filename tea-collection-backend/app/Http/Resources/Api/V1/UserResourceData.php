<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResourceData extends JsonResource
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
            'email' => $this->email,
            'role' => $this->role,
            'status' => $this->status,
            'phone' => $this->phone,
            'user_type' => $this->user_type,
            'profile_photo_path' => $this->profile_photo_path,
            'designation' => $this->designation,
            'warehouses' => $this->warehouses,
            'last_login_device' => $this->last_login_device,
            'last_login_at' => $this->last_login_at,
            'app_version' => $this->app_version,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
