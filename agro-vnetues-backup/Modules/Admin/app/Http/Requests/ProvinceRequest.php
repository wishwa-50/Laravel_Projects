<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProvinceRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'province' => [
                'required',
                'regex:/^[a-zA-Z]+(?:\s[a-zA-Z]+)*$/',
                'max:100',
                Rule::unique('provinces','province')->whereNull('deleted_at'),
            ]
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $provinceId = $this->route('province');
            $rules['province'][] = Rule::unique('provinces','province')->ignore($provinceId)->whereNull('deleted_at');
        } else {
            $rules['province'][] = Rule::unique('provinces','province')->whereNull('deleted_at');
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
