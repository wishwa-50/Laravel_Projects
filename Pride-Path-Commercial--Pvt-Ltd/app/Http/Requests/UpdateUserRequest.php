<?php

namespace App\Http\Requests;

use App\Rules\NIC;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Retrieve the user ID from the route parameters
        $userId = $this->route('user');
        $rules = [
            'full_name' => 'required|string|max:250',
            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:250',
                Rule::unique('users', 'email')->ignore($userId)
            ],
            'name_with_initials' => 'required|string|max:250',
            'contact_no' => [
                'required',
                'min:10',
                'max:15',
                'regex:/^[0-9\+]{10,15}$/'
            ],
            'address' => 'required|string|max:500',
            'designation_id' => 'required|not_in:0|exists:designations,id',
            'nic' => [
                'required',
                'string',
                'max:12',
                'min:9',
                new NIC(),
                Rule::unique('user_details', 'nic')->where(function ($query) use ($userId) {
                    return $query->where('user_id', '!=', $userId);
                })
            ],
            'joining_date' => 'required|date',
        ];

        return $rules;
    }
}
