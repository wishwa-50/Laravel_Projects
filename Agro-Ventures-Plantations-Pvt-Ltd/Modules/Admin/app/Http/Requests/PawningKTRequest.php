<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PawningKTRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {

        $rules = [
            'code' => 'required|string|max:10|unique:pawning_k_ts,code',
            'name' => 'required|string|max:250',
            'pawning_type_id' => 'required|exists:pawning_types,id',
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['code'] = 'required|string|max:20|unique:pawning_k_ts,code,' . $this->route('pawning_kt');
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
