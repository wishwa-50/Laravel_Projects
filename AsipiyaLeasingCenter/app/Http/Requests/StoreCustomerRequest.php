<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {

        // dd($this->all());
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $branchId = session('branch_id');

        return [
            'customer_photo' => 'nullable',
            'customer_code' => [
                'required',
                'string',
                'max:50',
            ],
            'title' => 'required|string|max:10',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'full_name' => 'required|string|max:255',
            'name_with_initials' => 'required|string|max:100',
            'email' => 'nullable|email|max:150|unique:customers,email',
            'contact_no_01' => [
                'required',
                'string',
                'max:15',
                Rule::unique('customers', 'contact_no')->where(function ($query) use ($branchId) {
                    return $query->where('branch_id', $branchId);
                }),
            ],
            'contact_no_02' => 'nullable|string|max:15',
            'new_nic' => [
                'required',
                'string',
                'max:20',
                Rule::unique('customers', 'new_nic')->where(function ($query) use ($branchId) {
                    return $query->where('branch_id', $branchId);
                }),
                'unique:customers,new_nic',
                'unique:customers,old_nic',
            ],
            // 'old_nic' => 'required|string|max:20', // If field exists
            'gender' => 'required|string',
            'dob' => 'required|date',
            'civil_status' => 'required|string',
            'per_address_line_1' => 'required|string|max:255',
            'per_address_line_2' => 'required|string|max:255',
            'per_address_line_3' => 'required|string|max:255',
            'postal_address_line_1' => 'nullable|string|max:255',
            'postal_address_line_2' => 'nullable|string|max:255',
            'postal_address_line_3' => 'nullable|string|max:255',
            'postal_city' => 'required|string|max:100',
            'postal_province' => 'required|string|max:100',
            'route_id' => 'nullable|integer|exists:routes,id',
            'group_id' => 'nullable|integer',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',

            // Customer Bank Accounts
            'customerBankAccounts' => 'nullable|array',
            'customerBankAccounts.*.bank_name' => 'nullable|string',
            'customerBankAccounts.*.account_name' => 'nullable|string',
            'customerBankAccounts.*.account_number' => [
                'nullable',
                'string',
            ],
            'customerBankAccounts.*.branch' => 'nullable|string',
            'customerBankAccounts.*.bank_code' => 'nullable|string',

            // Occupations
            'occupations' => 'nullable|array',
            'occupations.*.type' => 'nullable|string',
            'occupations.*.designation' => 'nullable|string',
            'occupations.*.br_no' => 'nullable|string',
            'occupations.*.business_address_01' => 'nullable|string',
            'occupations.*.business_address_02' => 'nullable|string',
            'occupations.*.business_address_03' => 'nullable|string',
            'occupations.*.monthly_salary_income' => 'nullable',
            'occupations.*.from_date' => 'nullable|string',
            'occupations.*.to_date' => 'nullable|string',
            'occupations.*.longitude' => 'nullable|string',
            'occupations.*.contact_no' => 'nullable|string',
            'occupations.*.email' => 'nullable|email',

            // New Array Validations
            'customerOccupations' => 'nullable|array',
            'customerOccupations.*.type' => 'nullable|string',
            'customerOccupations.*.designation' => 'nullable|string',
            'customerOccupations.*.br_no' => 'nullable|string',
            'customerOccupations.*.business_address_01' => 'nullable|string',
            'customerOccupations.*.business_address_02' => 'nullable|string',
            'customerOccupations.*.business_address_03' => 'nullable|string',
            'customerOccupations.*.monthly_salary_income' => 'nullable',
            'customerOccupations.*.from_date' => 'nullable|string',
            'customerOccupations.*.to_date' => 'nullable|string',
            'customerOccupations.*.longitude' => 'nullable|string',
            'customerOccupations.*.contact_no' => 'nullable|string',
            'customerOccupations.*.email' => 'nullable|email',

            'customerDocuments' => 'nullable|array',
            'customerDocuments.*.name' => 'required|string|distinct',
            'customerDocuments.*.file' => 'required',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'customer_code.required' => 'Customer Number is required.',
            'customer_code.unique' => 'This Customer Number already exists.',
            'title.required' => 'Title is required.',
            'first_name.required' => 'First Name is required.',
            'last_name.required' => 'Last Name is required.',
            'full_name.required' => 'Full Name is required.',
            'name_with_initials.required' => 'Name with Initials is required.',
            'email.required' => 'Email is required.',
            'email.unique' => 'This Email already exists.',
            'contact_no_01.required' => 'Contact Number is required.',
            'new_nic.required' => 'NIC is required.',
            'new_nic.unique' => 'This NIC already exists.',
            'gender.required' => 'Gender is required.',
            'dob.required' => 'Date of Birth is required.',
            'civil_status.required' => 'Civil Status is required.',
            'per_address_line_1.required' => 'Address Line 1 is required.',
            'per_address_line_2.required' => 'Address Line 2 is required.',
            'per_address_line_3.required' => 'Address Line 3 is required.',
            'postal_city.required' => 'City is required.',
            'postal_province.required' => 'Province is required.',
            'route.required' => 'Route selection is required.',
            'account_name.required_with' => 'Account Name is required when Bank is selected.',
            'account_number.required_with' => 'Account Number is required when Bank is selected.',
            'branch.required_with' => 'Branch is required when Bank is selected.',
        ];
    }
}
