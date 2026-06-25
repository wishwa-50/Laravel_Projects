<?php

namespace Modules\Hr\app\Http\Requests;

use App\Rules\CommonRule;
use Illuminate\Foundation\Http\FormRequest;

class EmployeeChangePasswordRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'password' => ['required', 'string', 'min:8'],
            'password_confirmation' => ['required_with:password', 'same:password'],
        ];
        return $rules;
    }

    public function messages(): array
    {
        $fields = array_keys($this->rules());
        return CommonRule::commonMessages($fields);
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
