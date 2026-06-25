<?php

namespace Modules\Leasings\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeasingFacilityHasGuarantorRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'facility_code' => [
                'required',
                'string',
                Rule::unique('leasing_facility_has_guarantors')->where(function ($query) {
                    return $query->where('facility_code', $this->facility_code)
                        ->where('guarantor', $this->guarantor);
                })->ignore($this->route('guarantor_detail')),
            ],
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'customer_code' => ['required', 'string'],
            'nic' => [
                'required',
                'string',
                'max:20',
                Rule::unique('leasing_facility_has_guarantors')->where(function ($query) {
                    return $query->where('facility_code', $this->facility_code)
                        ->where('nic', $this->nic);
                })->ignore($this->route('guarantor_detail')),
            ],
            'title_id' => ['required', 'integer', 'exists:titles,id'],
            'full_name' => ['required', 'string', 'max:255'],
            'name_with_initial' => ['required', 'string', 'max:255'],
            'marital_status' => ['required', 'string'],
            'gender' => ['required'],
            'relationship_id' => ['required', 'integer', 'exists:relationships,id'],
            'dob' => ['required', 'date'],
            'mobile_no' => ['required', 'string', 'max:15'],
            'province_id' => ['required', 'integer', 'exists:provinces,id'],
            'district_id' => ['required', 'integer', 'exists:districts,id'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'occupation_id' => ['required'],
            'permanent_address' => ['required', 'string', 'max:500'],
            'guarantor' => ['required'],
            'nic_frnt_image' => ['image', 'mimes:jpeg,png,jpg', 'max:20000'],
            'nic_back_image' => ['image', 'mimes:jpeg,png,jpg', 'max:20000']
        ];

        return $rules;
    }

    /**
     * Get the custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'facility_code.unique' => 'The combination of Facility Code and Guarantor already exists. Please choose a different combination.',
            'nic.unique' => 'The NIC already exists for this Facility Code.',
            'guarantor.min' => 'A minimum of 2 guarantors are required.',
            'guarantor.max' => 'A maximum of 3 guarantors are allowed.',
            'city_id.required' => 'The DSD ID is required.',
            'city_id.integer' => 'The DSD ID must be an integer.',
            'city_id.exists' => 'The selected DSD ID is invalid.',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}

