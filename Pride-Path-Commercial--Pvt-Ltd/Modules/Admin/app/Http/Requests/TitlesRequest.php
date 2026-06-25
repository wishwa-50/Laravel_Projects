<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TitlesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $titleId = $this->route('title');

        $rules = [
            'title' => ['required'],
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['title'][] = Rule::unique('titles')->ignore($titleId);
        } else {
            $rules['title'][] = 'unique:titles';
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
