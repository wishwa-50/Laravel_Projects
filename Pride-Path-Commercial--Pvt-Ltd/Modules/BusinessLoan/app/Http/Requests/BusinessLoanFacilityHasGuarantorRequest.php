<?php

namespace Modules\BusinessLoan\app\Http\Requests;

use App\Rules\NIC;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BusinessLoanFacilityHasGuarantorRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $id = $this->route('guarantor_detail');
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');

        return [
            'facility_code' => [
                'required',
                $isUpdate ? 'nullable' : 'required',
                'string',
                Rule::unique('business_loan_facility_has_guarantors')
                    // The unique rule must ignore the current record based on its ID.
                    ->ignore($id, 'id')
                    ->where(function ($query) {
                        return $query->where('facility_code', $this->facility_code)
                            ->where('gurantor', $this->gurantor);
                    }),
            ],
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'customer_code' => ['required', 'string'],
            'nic' => [
                // 'required',
                $isUpdate ? 'nullable' : 'required',
                'string',
                'max:20',
                new NIC,
                Rule::unique('business_loan_facility_has_guarantors')
                    // For update requests, it must ignore the current guarantor's NIC.
                    ->ignore($id, 'id')
                    ->where(function ($query) {
                        return $query->where('facility_code', $this->facility_code);
                    }),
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
            'gurantor' => ['required']
        ];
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
}

