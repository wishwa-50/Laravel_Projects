<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GroupRequest extends FormRequest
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
        return [
            'group_code' => 'required|string|max:255',

            'leader_id'  => 'nullable|integer|exists:customers,id', // Check if customer exists
            'contact_no'  => 'required|regex:/^[0-9]+$/|min:7|max:15',
            'center_id'  => 'required|integer', // Assuming center_id is integer foreign key
            'group_id'   => 'nullable|integer',
        ];
    }

    public function messages()
    {
        return [
            // Group Code
            'group_code.required' => 'Please enter the name of the group.',
            'group_code.string'   => 'The group name must be valid text.',
            'group_code.max'      => 'The group name cannot exceed 255 characters.',

            // Contact Number (Strict Digits)
            'contact_no.required'  => 'A contact number is required.',
            'contact_no.regex'     => 'The contact number must contain only numbers (no letters, spaces, or symbols).',
            'contact_no.min'       => 'The contact number must be at least 7 digits long.',
            'contact_no.max'       => 'The contact number cannot be longer than 15 digits.',

            // Center ID
            'center_id.required' => 'You must select a valid center.',
            'center_id.integer'  => 'The center ID must be a valid integer.',

            // Group ID
            'group_id.integer' => 'The group ID must be a valid integer.',
        ];
    }
}
