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
            'customer_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('customers', 'customer_code')->where(function ($query) use ($branchId) {
                    return $query->where('branch_id', $branchId);
                }),
            ],
            'title' => 'required|string|max:10',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'full_name' => 'required|string|max:255',
            'name_with_initials' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:customers,email',
            'contact_no_01' => [
                'required',
                'string',
                'max:15',
                Rule::unique('customers', 'contact_no')->where(function ($query) use ($branchId) {
                    return $query->where('branch_id', $branchId);
                }),
            ],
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
            'postal_city' => 'required|string|max:100',
            'postal_province' => 'required|string|max:100',
            'route_id' => 'required|integer|exists:routes,id',

            // Conditional Bank Validation: if bank_name is present, others are required
            'bank_name' => 'nullable|string',
            'account_name' => 'required_with:bank_name|string|nullable',
            'account_number' => [
                'required_with:bank_name',
                'string',
                'nullable',
                Rule::unique('customer_has_bank', 'account_number')->where(function ($query) use ($branchId) {
                    return $query->where('branch_id', $branchId);
                }),
            ],
            'branch' => 'required_with:bank_name|string|nullable',
            'bank_code' => 'required_with:bank_name|string|nullable',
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
