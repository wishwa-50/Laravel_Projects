<?php

namespace App\Http\Requests;

use App\Rules\NIC;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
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
        return [
            'full_name' => 'required|string|max:250',
            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:250',
            ],
            'password' => 'required|string|min:8|confirmed',
            'name_with_initials' => ['required'],
            'contact_no' => ['required', 'min:10', 'regex:/^\+?\d+$/'],
            'address' => ['required'],
            'designation_id' => ['required', 'not_in:0'],
            'nic' => [
                'required',
                'string',
                'max:12',
                'min:9',
                new NIC(), 'unique:user_details,nic'],
            'joining_date' => ['required', 'date'],
            'avatar' => 'image|mimes:jpeg,png,jpg,gif|max:4096',
            'roles' => ['required'],
            'branch_id' => ['required','exists:branches,id'],
        ];
    }
}
