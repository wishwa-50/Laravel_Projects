<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\AppSettings;
use App\Models\LeadHasImages;

class UpdateCustomerLeadRequest extends FormRequest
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
        $lead = $this->route('lead');
        $leadId = $lead ? $lead->id : null;

        return [
            'customer_photo' => 'nullable',
            'customer_code' => ['nullable', 'string', 'max:50'],
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'title' => 'required|string|max:10',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'full_name' => 'required|string|max:255',
            'name_with_initials' => 'required|string|max:100',
            'email' => [
                'nullable', 
                'email', 
                'max:150',
                \Illuminate\Validation\Rule::unique('customer_leads', 'email')->ignore($leadId)
            ],
            'contact_no_01' => [
                'required', 
                'numeric', 
                'digits_between:1,15',
                \Illuminate\Validation\Rule::unique('customer_leads', 'phone_number')->ignore($leadId)
            ],
            'contact_no_02' => 'nullable|numeric|digits_between:1,15',
            'lan_number' => 'nullable|string|max:15',
            'note' => 'nullable|string',
            'loan_amount' => 'required|numeric|min:0',
            'loan_period' => 'nullable|string|min:0',
            'collection_type' => 'required|string|in:daily,weekly,bi-weekly',
            'type' => 'required|string|in:group,individual,business,leasing',
            'business_category_id' => 'nullable|integer|exists:business_categories,id',
            'new_nic' => [
                'required', 
                'string', 
                'max:20',
                \Illuminate\Validation\Rule::unique('customer_leads', 'new_nic')->ignore($leadId)
            ],
            'old_nic' => 'nullable|string|max:20',
            'gender' => 'required|string',
            'dob' => 'nullable|date',
            'civil_status' => 'nullable|string',
            'per_address_line_1' => 'nullable|string|max:255',
            'per_address_line_2' => 'nullable|string|max:255',
            'per_address_line_3' => 'nullable|string|max:255',
            'postal_address_line_1' => 'nullable|string|max:255',
            'postal_address_line_2' => 'nullable|string|max:255',
            'postal_address_line_3' => 'nullable|string|max:255',
            'postal_city' => 'nullable|string|max:100',
            'postal_province' => 'nullable|string|max:100',
            'bus_address_line_1' => 'nullable|string|max:255',
            'bus_address_line_2' => 'nullable|string|max:255',
            'bus_address_line_3' => 'nullable|string|max:255',
            'bus_city' => 'nullable|string|max:100',
            'bus_province' => 'nullable|string|max:100',
            'bus_latitude' => 'nullable|numeric',
            'bus_longitude' => 'nullable|numeric',
            'route_id' => 'required|integer|exists:route,id_route',
            'group_id' => 'nullable|string',

            // Occupations
            'occupations' => 'nullable|array',
            'occupations.*.type' => 'nullable|string',
            'occupations.*.designation' => 'nullable|string',
            'occupations.*.br_no' => 'nullable|string',
            'occupations.*.business_address_01' => 'nullable|string',
            'occupations.*.business_address_02' => 'nullable|string',
            'occupations.*.business_address_03' => 'nullable|string',
            'occupations.*.city' => 'nullable|string',
            'occupations.*.province' => 'nullable|string',
            'occupations.*.business_category_id' => 'nullable|integer|exists:business_categories,id',
            'occupations.*.monthly_salary_income' => 'nullable',
            'occupations.*.from_date' => 'nullable|string',
            'occupations.*.to_date' => 'nullable|string',
            'occupations.*.latitude' => 'nullable|numeric',
            'occupations.*.longitude' => 'nullable|numeric',
            'occupations.*.contact_no' => 'nullable|string',
            'occupations.*.email' => 'nullable|email',
            'occupations.*.business_started_year' => 'nullable|string',
            'occupations.*.owns_bank_account' => 'nullable|boolean',

            // Bank Accounts
            'bank_accounts' => 'nullable|array',
            'bank_accounts.*.bank_name' => 'nullable|string',
            'bank_accounts.*.account_name' => 'nullable|string',
            'bank_accounts.*.account_no' => 'nullable|string',
            'bank_accounts.*.branch' => 'nullable|string',
            'bank_accounts.*.bank_code' => 'nullable|string',

            // Documents
            'customerDocuments' => 'nullable|array',
            'customerDocuments.*.name' => 'required|string',
            'customerDocuments.*.file' => 'nullable',

            // First Visit fields
            'first_visit_handed_over_document' => 'nullable|string',
            'first_visit_sheduled_date' => 'nullable|date',
            'first_visit_visited_date' => 'nullable|date',
            'first_visit_latitude' => 'nullable|string',
            'first_visit_longitude' => 'nullable|string',
            'location_mismatch_status' => 'nullable|string',
            'first_visit_visited' => 'nullable|boolean',

            // Second Visit fields
            'second_visit_location' => 'nullable|string',
            'second_visit_comment' => 'nullable|string',
            'second_visit_approve_amount' => 'nullable|numeric|min:0',
            'second_visit_stock_value' => 'nullable|numeric|min:0',
            'second_visit_visited_date' => 'nullable|date',
            'second_visit_approval_status' => 'nullable|string',

            // Agreement Signing fields
            'agreement_signing_date' => 'nullable|date',
            'agreement_location' => 'nullable|string',
            'agreement_comment' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Full name is required.',
            'contact_no_01.required' => 'Primary contact number is required.',
            'type.required' => 'Type is required.',
            'type.in' => 'Type must be one of: group, individual, business, or leasing.',
            'email.email' => 'Please provide a valid email address.',
            'latitude.numeric' => 'Latitude must be a valid number.',
            'longitude.numeric' => 'Longitude must be a valid number.',
            'new_nic.required' => 'NIC is required.',
            'title.required' => 'Title is required.',
            'first_name.required' => 'First Name is required.',
            'last_name.required' => 'Last Name is required.',
        ];
    }
}
