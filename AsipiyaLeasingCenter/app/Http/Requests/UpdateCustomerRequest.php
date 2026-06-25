<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $branchId = session('branch_id');
        $customerId = $this->route('customer') ? $this->route('customer')->id : null;

        return [
            'customer_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('customers', 'customer_code')
                    ->ignore($customerId)
                    ->where(function ($query) use ($branchId) {
                        return $query->where('branch_id', $branchId);
                    }),
            ],
            'title' => 'required|string|max:10',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'full_name' => 'required|string|max:255',
            'name_with_initials' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('customers', 'email')->ignore($customerId),
            ],
            'contact_no_01' => [
                'required',
                'string',
                'max:15',
                Rule::unique('customers', 'contact_no')
                    ->ignore($customerId) // contact_no checks against contact_no column, but input is contact_no_01 (mapped in controller)
                    // Wait, validation Rule unique checks DB column 'contact_no'.
                    // If input is 'contact_no_01', Laravel validates 'contact_no_01' attribute against DB column.
                    // But DB column is 'contact_no' (or 'contact_no_01'?).
                    // In StoreCustomerRequest it was: Rule::unique('customers', 'contact_no')...
                    // That implies it checks if value of 'contact_no_01' exists in 'contact_no' column.
                    ->where(function ($query) use ($branchId) {
                        return $query->where('branch_id', $branchId);
                    }),
            ],
            'contact_no_02' => 'nullable|string|max:15',
            'lan_number' => 'nullable|string|max:15',
            'new_nic' => [
                'required',
                'string',
                'max:20',
                Rule::unique('customers', 'new_nic')
                    ->ignore($customerId)
                    ->where(function ($query) use ($branchId) {
                        return $query->where('branch_id', $branchId);
                    }),
            ],
            'old_nic' => 'nullable|string|max:20',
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
            'route_id' => 'required|integer|exists:routes,id',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',

            'type' => 'nullable|string',
            'designation' => 'nullable|string',
            'monthly_salary_income' => 'nullable|numeric',
            'br_no' => 'nullable|string',
            'business_address_01' => 'nullable|string',
            'business_address_02' => 'nullable|string',
            'business_address_03' => 'nullable|string',
            'occupation_contact_no_01' => 'nullable|string',
            'occupation_email' => 'nullable|email',
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|string', // Could be 'Top Date' (text) or date
            'occupation_longitude' => 'nullable|string',
            'occupation_latitude' => 'nullable|string',
            'note' => 'nullable|string',

            // Conditional Bank Validation
            'bank_name' => 'nullable|string',
            'account_name' => 'required_with:bank_name|string|nullable',
            'account_number' => [
                'required_with:bank_name',
                'string',
                'nullable',
                // Rule::unique('customer_has_bank', 'account_number')->ignore... logic if checking bank
            ],
            'branch' => 'required_with:bank_name|string|nullable',
            'bank_code' => 'required_with:bank_name|string|nullable',

            // Customer Bank Accounts
            'customerBankAccounts' => 'nullable|array',
            'customerBankAccounts.*.bank_name' => 'nullable|string',
            'customerBankAccounts.*.account_name' => 'nullable|string',
            'customerBankAccounts.*.account_no' => [
                'nullable',
                'string',
            ],
            'customerBankAccounts.*.branch' => 'nullable|string',
            'customerBankAccounts.*.branch_code' => 'nullable|string',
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
            'customerDocuments.*.file' => 'nullable', // Note: updating file is optional usually
        ];
    }
}
