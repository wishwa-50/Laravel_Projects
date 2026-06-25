<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DesignationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {

        $rules = [
            'code' => 'required|string|min:2|unique:designations,code',
            'designation' => 'required|string|unique:designations,designation',
        ];
        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['code'] = 'required|string|unique:designations,code,' . $this->route('designation');
            $rules['designation'] = 'required|string|unique:designations,designation,' . $this->route('designation');
        }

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
