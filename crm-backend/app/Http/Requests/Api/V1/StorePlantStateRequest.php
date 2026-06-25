<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePlantStateRequest extends FormRequest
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
        $plantStateId = $this->route('plant_state') ?? null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'province_id' => ['required', 'integer', 'exists:provinces,id'],
            'district_id' => [
                'required',
                'integer',
                Rule::exists('districts', 'id')->where(function ($query) {
                    $query->where('province_id', $this->province_id);
                }),
            ],
            'gnd' => [
                'required',
                'integer',
               Rule::exists('gn_divisions', 'id')->where(function ($query) {
                    $query->where('district_id', $this->district_id);
                }),
            ],
            'expected_trees' => ['nullable','integer','min:0'],
            'latitude' => [
                'nullable',
                'numeric',
                'regex:/^-?([0-8]?\d(\.\d{1,8})?|90(\.0{1,8})?)$/'
            ],
            'longitude' => [
                'nullable',
                'numeric',
                'regex:/^-?(180(\.0{1,8})?|((1[0-7]\d)|(\d{1,2}))(\.\d{1,8})?)$/'
            ],
        ];
    }
}
