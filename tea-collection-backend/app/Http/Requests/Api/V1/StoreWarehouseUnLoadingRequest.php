<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\WarehouseStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreWarehouseUnLoadingRequest extends FormRequest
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
            'vehicle_session_id' => ['required', 'exists:vehicle_sessions,id'],
            'warehouse_id' => ['required', 'exists:warehouses,id'],
            'matured_leaf_weight' => ['required', 'numeric', 'min:0'],
            'end_mileage' => ['required', 'numeric', 'min:0'],
        ];
    }
}
