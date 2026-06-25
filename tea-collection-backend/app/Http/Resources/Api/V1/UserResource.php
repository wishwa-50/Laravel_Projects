<?php

namespace App\Http\Resources\Api\V1;

use App\Enums\VehicleSessionStatus;
use App\Enums\VehicleStatus;
use App\Models\Api\V1\Vehicle;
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
        $activeSession = $this->vehicleSessions()
            ->where('status', VehicleSessionStatus::ACTIVE)
            ->latest('id')
            ->first();

        // Handle enum case properly
        $userType = $this->user_type instanceof \App\Enums\UserType
            ? $this->user_type->value
            : $this->user_type;

        // Permissions only for web (non-Super Admin)
        if ($this->getRoleNames()->first() !== 'Super Admin' && $userType === 'web') {
            $permissions = $this->getAllPermissions()->pluck('name');
        } else {
            $permissions = [];
        }

        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->getRoleNames()->first(),
            'user_type' => $userType,
            'permissions' => $permissions,
        ];

        // Only for mobile users → return available vehicles
        if ($userType === 'mobile') {
            $data['available_vehicles'] = Vehicle::where('status', VehicleStatus::AVAILABLE)
                ->get()
                ->map(fn ($v) => [
                    'id' => $v->id,
                    'name' => $v->name,
                    'capacity' => $v->capacity,
                    'status' => $v->status,
                    'vehicle_type_id' => $v->vehicle_type_id,
                ]);
        }
        // Otherwise, show active session (for web users)
        else {

            if ($activeSession) {
                $data['vehicle_session'] = [
                    'vehicle_session_id' => $activeSession->id,
                    'vehicle_name' => $activeSession->vehicle->name ?? null,
                    'vehicle_id' => $activeSession->vehicle_id,
                    'type' => $activeSession->type,
                    'start_at' => $activeSession->start_at,
                    'status' => $activeSession->status,
                ];
            }
        }

        return $data;
    }
}
