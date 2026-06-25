<?php

namespace App\Http\Requests;

use App\Models\AppSettings;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCustomerLeadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    // /**
    //  * Get the validation rules that apply to the request.
    //  */
    // public function rules(): array
    // {
    //     $rules = [
    //         'full_name' => ['required', 'string', 'max:255'],
    //         'phone_number' => ['required', 'string', 'max:20'],
    //         'email' => ['nullable', 'email', 'max:255'],
    //         'type' => ['required', 'string', 'in:group,individual,business,leasing'],
    //         'periods' => ['required', 'string', 'max:255'],
    //         'address' => ['nullable', 'string'],
    //         'notes' => ['nullable', 'string'],
    //         'latitude' => ['nullable', 'numeric', 'between:-90,90'],
    //         'longitude' => ['nullable', 'numeric', 'between:-180,180'],
    //         'loan_amount' => ['required', 'numeric', 'min:0'],
    //         'business_category_id' => ['required', 'exists:business_categories,id'],
    //     ];

    //     // Helper closure to add rules
    //     $addRules = function ($settingKey) use (&$rules) {
    //         $setting = AppSettings::where('key', $settingKey)->value('value');
    //         if ($setting) {
    //             $types = json_decode($setting, true);
    //             if (is_array($types)) {
    //                 foreach ($types as $type) {
    //                     $fieldName = 'image_' . str_replace(' ', '_', strtolower($type['name']));
    //                     $fieldName = preg_replace('/[^a-z0-9_]/', '_', $fieldName);

    //                     $isRequired = isset($type['is_required']) && $type['is_required'];

    //                     // Rule for the array itself
    //                     $rules[$fieldName] = $isRequired ? ['required', 'array'] : ['nullable', 'array'];

    //                     // Rule for each file inside the array
    //                     // We use * wildcard to validate each item in the array
    //                     $rules[$fieldName . '.*'] = ['file', 'mimes:jpeg,jpg,png,gif,webp,pdf', 'max:10240'];
    //                 }
    //             }
    //         }
    //     };

    //     // Add rules for each image type category
    //     $addRules('image_types');
    //     $addRules('guardian_image_types');
    //     $addRules('guarantor_image_types');

    //     return $rules;
    // }

    // /**
    //  * Get custom messages for validator errors.
    //  */
    // public function messages(): array
    // {
    //     $messages = [
    //         'full_name.required' => 'Full name is required.',
    //         'phone_number.required' => 'Phone number is required.',
    //         'type.required' => 'Type is required.',
    //         'type.in' => 'Type must be one of: group, individual, business, or leasing.',
    //         'periods.required' => 'Periods is required.',
    //         'email.email' => 'Please provide a valid email address.',
    //         'latitude.numeric' => 'Latitude must be a valid number.',
    //         'longitude.numeric' => 'Longitude must be a valid number.',
    //         'business_category_id.required' => 'Business category is required.',
    //     ];

    //     // Get image types from app_settings for custom messages
    //     $imageTypesSetting = AppSettings::where('key', 'image_types')->value('value');

    //     if ($imageTypesSetting) {
    //         $imageTypes = json_decode($imageTypesSetting, true);

    //         if (is_array($imageTypes) && count($imageTypes) > 0) {
    //             foreach ($imageTypes as $imageType) {
    //                 $fieldName = 'image_' . str_replace(' ', '_', strtolower($imageType['name']));
    //                 $fieldName = preg_replace('/[^a-z0-9_]/', '_', $fieldName);
    //                 $displayName = $imageType['name'];

    //                 $messages[$fieldName . '.required'] = "{$displayName} image is required.";
    //                 $messages[$fieldName . '.image'] = "{$displayName} must be an image file.";
    //                 $messages[$fieldName . '.mimes'] = "{$displayName} must be a jpeg, jpg, png, gif, or webp file.";
    //                 $messages[$fieldName . '.max'] = "{$displayName} file size must not exceed 10MB.";
    //             }
    //         }
    //     }

    //     return $messages;
    // }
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
                'nullable',
                'string',
                'max:50',
            ],
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'title' => 'required|string|max:10',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'full_name' => 'required|string|max:255',
            'name_with_initials' => 'required|string|max:100',
            'email' => 'nullable|email|max:150|unique:customer_leads,email',
            'contact_no_01' => [
                'required',
                'numeric',
                'digits_between:1,15',
                // Rule::unique('customer_leads', 'contact_no'),
            ],
            'contact_no_02' => 'nullable|numeric|digits_between:1,15',
            'lan_number' => 'nullable|string|max:15',
            'note' => 'nullable|string',
            'loan_amount' => 'required|numeric|min:0',
            'period' => 'nullable|string|min:0',
            'collection_type' => 'nullable|string|in:daily,weekly,bi-weekly',
            'business_category_id' => 'nullable|integer|exists:business_categories,id',
            'type' => 'nullable|string|in:group,individual,business,leasing',
            'new_nic' => [
                'nullable',
                'string',
                'max:20',
            ],
            'old_nic' => 'nullable|string|max:20', // If field exists
            'gender' => 'nullable|string',
            'dob' => 'nullable|date',
            'civil_status' => 'nullable|string',
            'per_address_line_1' => 'required|string|max:255',
            'per_address_line_2' => 'nullable|string|max:255',
            'per_address_line_3' => 'nullable|string|max:255',
            'postal_address_line_1' => 'nullable|string|max:255',
            'postal_address_line_2' => 'nullable|string|max:255',
            'postal_address_line_3' => 'nullable|string|max:255',
            'postal_city' => 'required|string|max:100',
            'postal_province' => 'required|string|max:100',
            'bus_address_line_1' => 'nullable|string|max:255',
            'bus_address_line_2' => 'nullable|string|max:255',
            'bus_address_line_3' => 'nullable|string|max:255',
            'bus_city' => 'nullable|string|max:100',
            'bus_province' => 'nullable|string|max:100',
            'bus_latitude' => 'nullable|numeric',
            'bus_longitude' => 'nullable|numeric',
            'route_id' => 'required|integer|exists:route,id_route',
            'group_id' => 'nullable|integer',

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
            'occupations.*.owns_bank_account' => 'nullable|boolean',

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
            'customerOccupations.*.owns_bank_account' => 'nullable|boolean',

            'customerDocuments' => 'nullable|array',
            'customerDocuments.*.name' => 'required|string',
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
