<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FinanceNoteRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'name' => 'required',
            'note_no' => [
                'required',
                Rule::unique('finance_notes', 'note_no')->whereNull('deleted_at'),
            ],
            'category_id' => 'required|array',
            'category_id.*' => [
                'required',
                'exists:finance_categories,id',
                Rule::unique('finance_note_gl_accounts', 'category_id')->whereNull('deleted_at'),
            ],
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH') || $this->route()->getName() === 'admin.notes.update') {
            $rules['note_no'] = [
                'required',
                Rule::unique('finance_notes', 'note_no')->ignore($this->route('note')),
            ];
            $rules['category_id.*'] = [
                'required',
                'exists:finance_categories,id',
                Rule::unique('finance_note_gl_accounts', 'category_id')->whereNull('deleted_at')->whereNot('note_id', $this->route('note')->id),
            ];

        }

        return $rules;
    }

    public function messages(): array
    {
        $messages = [];

        if ($this->has('category_id')) {
            foreach ($this->input('category_id') as $index => $categoryId) {
                $count = $index + 1;
                $messages["category_id.$index.unique"] = "The selected category $count is already associated with another note.";
            }
        }

        $messages += [
            'category_id.*.required' => 'The category field is required.',
            'category_id.*.exists' => 'The selected category is invalid.',
        ];

        return $messages;
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
