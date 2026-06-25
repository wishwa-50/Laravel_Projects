<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PawningTypesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'pawning_type' => 'required|string|max:20|unique:pawning_types,pawning_type',
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['pawning_type'] = 'required|string|max:20|unique:pawning_types,pawning_type,' . $this->route('pawning_type');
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
