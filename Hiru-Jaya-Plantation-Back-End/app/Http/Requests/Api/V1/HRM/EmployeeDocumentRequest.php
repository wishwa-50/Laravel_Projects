<?php

namespace App\Http\Requests\Api\V1\HRM;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeDocumentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $id = $this->route('document');
        $rules = [
            'employee_id' => ['required', 'not_in:0', 'exists:employees,id'],
            'file_type_id' => ['required', 'not_in:0', 'exists:file_types,id'],
            'file' => ['required', 'string'],
            'file_name' => ['required', 'string'],
        ];

        return $rules;
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
