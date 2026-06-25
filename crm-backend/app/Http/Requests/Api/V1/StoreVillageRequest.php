<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\VillageStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreVillageRequest extends FormRequest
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
                Rule::unique('villages', 'name')->ignore($this->route('village')),
            ],
            'city_id' => ['required', 'numeric', 'exists:cities,id'],
            'status' => ['nullable', new Enum(VillageStatus::class)],
        ];
    }
}
