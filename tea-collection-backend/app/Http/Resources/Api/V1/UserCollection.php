<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class UserCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'user_type' => $user->user_type,
                'role' => $user->getRoleNames()->first(),
                'status' => $user->status,
                'profile_photo_path' => $user->profile_photo_path,
                'designation' => $user->designation->name ?? null,
                'warehouse' => $user->warehouse->name ?? null,
                'created_at' => $user->created_at,
            ];
        })->toArray();
    }
}
