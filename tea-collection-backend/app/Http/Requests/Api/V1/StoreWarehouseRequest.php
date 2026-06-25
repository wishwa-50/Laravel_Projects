<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\WarehouseStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreWarehouseRequest extends FormRequest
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
            'name' => [
                'required',
                'string',
                'max:200',
               'unique:warehouses,name,' . $this->route('warehouse'),
            ],
            'address' => ['required', 'string', 'max:500'],
            'village_id' => ['required', 'numeric', 'exists:villages,id'],
            'telephone' => ['nullable', 'string', 'max:15'],
            'status' => ['nullable', new Enum(WarehouseStatus::class)],
        ];
    }
}
