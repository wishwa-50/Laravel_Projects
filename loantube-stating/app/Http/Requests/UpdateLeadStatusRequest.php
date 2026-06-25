<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLeadStatusRequest extends FormRequest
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
        $status = $this->input('status');

        // Common validation rules for all status transitions
        $commonRules = [
            'lead_id' => 'required|exists:customer_leads,id',
            'status' => [
                'required',
                'string',
                Rule::in([
                    'approve-for-first-visit-in-progress',
                    'approved-for-first-visit',
                    'approve-for-second-visit-in-progress',
                    'approved-for-second-visit',
                    'document-sigining-in-progress',
                    'document-siginig-complete',
                    'agreement-sigining-in-progress',
                    'agreement-sigining-complete',
                    'mapped-to-customer',
                    'rejected',
                ]),
            ],
            'user_id' => 'required',
            'visited_date' => 'required|date',
            'location' => 'required|array',
            'location.latitude' => 'required|numeric',
            'location.longitude' => 'required|numeric',

        ];

        $statusSpecificRules = [];

        switch ($status) {
            case 'approve-for-first-visit-in-progress':
            case 'document-sigining-in-progress':
            case 'mapped-to-customer':
            case 'rejected':
                // Only common rules required for these statuses
                $statusSpecificRules = [];
                break;

            case 'approve-for-second-visit-in-progress':
                $statusSpecificRules = [
                    'first_visit_address' => 'nullable|string|max:500',
                    // Document handed-over
                    'application_handed_over' => 'nullable|boolean',
                    // Document checklist
                    'nic_copy' => 'nullable|boolean',
                    'spouse_nic_copy' => 'nullable|boolean',
                    'marriage_children_certs' => 'nullable|boolean',
                    'utility_bill' => 'nullable|boolean',
                    'gramaniladhari_certificate' => 'nullable|boolean',
                    'br_copy' => 'nullable|boolean',
                    'rent_agreement' => 'nullable|boolean',
                    'bank_book_copy' => 'nullable|boolean',
                    'bank_statements' => 'nullable|boolean',
                    'income_tax_id' => 'nullable|boolean',
                    'salary_slips' => 'nullable|boolean',
                    'employer_letter' => 'nullable|boolean',
                    'business_residence_photos' => 'nullable|boolean',
                    'business_residence_location' => 'nullable|boolean',
                    'vehicle_photos' => 'nullable|boolean',
                    'vehicle_location' => 'nullable|boolean',
                    'hundred_ruppe_cheque' => 'nullable|boolean',
                    'approved_value' => 'nullable|numeric',
                    'stock_value' => 'nullable|numeric',
                    'location_images' => 'nullable|array',
                    'comments' => 'nullable|array',
                    'locations_mismtachs' => 'required|string',
                ];
                break;

            case 'approved-for-first-visit':
                $statusSpecificRules = [
                    'first_visit_address' => 'nullable|string',
                    'comments' => 'required|array',
                    'location_images' => 'nullable|array',
                    // Document handed-over
                    'application_handed_over' => 'nullable|boolean',
                    // Document checklist
                    'nic_copy' => 'nullable|boolean',
                    'spouse_nic_copy' => 'nullable|boolean',
                    'marriage_children_certs' => 'nullable|boolean',
                    'utility_bill' => 'nullable|boolean',
                    'gramaniladhari_certificate' => 'nullable|boolean',
                    'br_copy' => 'nullable|boolean',
                    'rent_agreement' => 'nullable|boolean',
                    'bank_book_copy' => 'nullable|boolean',
                    'bank_statements' => 'nullable|boolean',
                    'income_tax_id' => 'nullable|boolean',
                    'salary_slips' => 'nullable|boolean',
                    'employer_letter' => 'nullable|boolean',
                    'business_residence_photos' => 'nullable|boolean',
                    'business_residence_location' => 'nullable|boolean',
                    'vehicle_photos' => 'nullable|boolean',
                    'vehicle_location' => 'nullable|boolean',
                    'locations_mismtachs' => 'nullable|string',
                    'hundred_ruppe_cheque' => 'nullable|boolean',
                ];
                break;

            case 'approved-for-second-visit':
            case 'document-siginig-complete':
                $statusSpecificRules = [
                    'first_visit_address' => 'nullable|string',
                    'comments' => 'required|array',
                    'location_images' => 'required|array',
                    'approved_value' => 'nullable|numeric',
                    'stock_value' => 'nullable|numeric',
                    'locations_mismtachs' => 'required|string',
                    'hundred_ruppe_cheque' => 'nullable|boolean',
                ];
                break;
        }

        return array_merge($commonRules, $statusSpecificRules);
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'lead_id.exists' => 'The selected customer lead is invalid.',
            'status.in' => 'The selected status is invalid.',
            'user_id.exists' => 'The selected user is invalid.',
            'location_images.*.required' => 'Each location image is required.',
        ];
    }
}
