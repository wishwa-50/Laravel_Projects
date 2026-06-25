<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGnDivisionRequest extends FormRequest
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

        $gn_divisionId = $this->route('grama_niladhari_devision') ?? null;

        return [
            'province_id' => ['required', 'integer', 'exists:provinces,id'],
            'district_id' => [
                'required',
                'integer',
                Rule::exists('districts', 'id')->where(function ($query) {
                    $query->where('province_id', $this->province_id);
                }),
            ],
            'gnd_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('gn_divisions', 'gnd_name')->ignore($gn_divisionId),
            ],
            'gnd_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('gn_divisions', 'gnd_code')->ignore($gn_divisionId),
            ],

        ];
    }

     public function messages(): array
    {
        return [
            'district_id.exists' => 'The selected district does not belong to the chosen province.',
        ];
    }
}
