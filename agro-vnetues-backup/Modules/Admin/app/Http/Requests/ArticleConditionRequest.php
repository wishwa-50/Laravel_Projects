<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleConditionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {

        $rules = [
            'code' => 'required|string|max:10|unique:article_conditions,code',
            'name' => 'required|string|max:250',
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['code'] = 'required|string|max:20|unique:article_conditions,code,'.$this->route('article_condition');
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
