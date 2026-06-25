<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\VehicleSessionStatus;
use App\Enums\VehicleSessionType;
use App\Enums\WarehouseStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreVehicleSessionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'type' => ['required', new Enum(VehicleSessionType::class)],
            'start_at' => 'required|date',
            'start_mileage' => 'nullable|numeric',
        ];
    }
}
