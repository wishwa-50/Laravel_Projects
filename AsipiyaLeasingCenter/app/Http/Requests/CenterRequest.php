<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CenterRequest extends FormRequest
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
        // Assuming $id is the ID of the center you are updating
        $id = $this->route('center') ?? $this->route('id') ?? $this->input('center_id'); // or $request->center_id

        return [
            'center_name' => 'required|string|max:255',

            // 'regex' ensures only numbers 0-9. No letters, no spaces, no special chars.
            'contact_no'  => 'required|regex:/^[0-9]+$/|min:7|max:15',

            'adress'     => 'nullable|string|max:500',

            // Unique check: "Ignore this $id so I can save the same code back to the same row"
            'center_code' => 'required|string|alpha_dash|max:50|unique:centers,center_code,' . $id,

            'route_id'    => 'required|exists:routes,id',
            'customer_id' => 'nullable|integer|exists:customers,id',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
            'center_id'   => 'nullable|integer|exists:centers,id',
            'id_officer'  => 'nullable|integer',
            'scheduled_date_time' => 'nullable|string',
            'scheduled_end_time'  => 'nullable|string|after:scheduled_date_time',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        // Form sends 'address', DB uses 'adress'
        if ($this->has('address')) {
            $this->merge(['adress' => $this->address]);
        }

        // Form sends 'center_in_charge_customer_id', DB uses 'customer_id'
        if ($this->has('center_in_charge_customer_id')) {
            $this->merge(['customer_id' => $this->center_in_charge_customer_id]);
        }

        // If 'officer_id' is sent (e.g. from a hidden field or future edit), map to 'id_officer'
        if ($this->has('officer_id')) {
            $this->merge(['id_officer' => $this->officer_id]);
        }
    }
    public function messages()
    {
        return [
            // Center Name
            'center_name.required' => 'Please enter the name of the center.',
            'center_name.string'   => 'The center name must be valid text.',
            'center_name.max'      => 'The center name cannot exceed 255 characters.',

            // Contact Number (Strict Digits)
            'contact_no.required'  => 'A contact number is required.',
            'contact_no.regex'     => 'The contact number must contain only numbers (no letters, spaces, or symbols).',
            'contact_no.min'       => 'The contact number must be at least 7 digits long.',
            'contact_no.max'       => 'The contact number cannot be longer than 15 digits.',

            // Address
            'adress.string'       => 'The address must be a valid string.',
            'adress.max'          => 'The address is too long (max 500 characters).',

            // Center Code (Unique Check)
            'center_code.required' => 'The center code is mandatory.',
            'center_code.alpha_dash' => 'The code may only contain letters, numbers, dashes, and underscores.',
            'center_code.unique'   => 'This center code is already assigned to another center.',

            // Route & Customer IDs
            'route_id.required'    => 'You must select a valid route.',
            'route_id.exists'      => 'The selected route does not exist in our system.',
            'customer_id.integer'  => 'The customer ID must be a number.',
            'customer_id.exists'   => 'The selected customer is invalid.',

            // GPS Coordinates
            'latitude.numeric'     => 'Latitude must be a decimal number.',
            'latitude.between'     => 'Latitude must be between -90 and 90 degrees.',
            'longitude.numeric'    => 'Longitude must be a decimal number.',
            'longitude.between'    => 'Longitude must be between -180 and 180 degrees.',

            // Center ID (for updates/relationships)
            'center_id.integer'    => 'The ID must be a valid integer.',
            'center_id.exists'     => 'The specified center record was not found.',
        ];
    }
}
