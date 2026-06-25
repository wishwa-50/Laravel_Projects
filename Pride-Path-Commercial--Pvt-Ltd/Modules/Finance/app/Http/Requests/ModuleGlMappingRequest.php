<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ModuleGlMappingRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'module' => 'required',
            'type' => ['required', Rule::unique('finance_module_gl_mappings')->where(function ($query) {
                return $query->where('module', $this->module)->where('type', $this->type)->whereNull('deleted_at');
            })],
            'main_category_ids' => 'required|array',
            'sub_category_ids' => 'nullable|array',
            'category_ids' => 'nullable|array',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $id = $this->route('finance_gl_mapping')->id;
            $rules['type'] = ['required', Rule::unique('finance_module_gl_mappings')->where(function ($query) use ($id) {
                return $query->where('module', $this->module)->where('type', $this->type)->whereNull('deleted_at')->where('id', '!=', $id);
            })];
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
