<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CrediDebitNoteRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules= [
            'branch_id.*' => 'required',
            'type.*' => 'required',
            'gl_id.*' => 'required',
            'amount.*' => 'required|numeric',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {

        } else {

        }

        return $rules;
    }

    public function messages()
    {
        return [
            'branch_id.*.required' => 'Branch field is required for each entry.',
            'type.*.required' => 'Type field is required for each entry.',
            'gl_id.*.required' => 'GL Account field is required for each entry.',
            'amount.*.required' => 'Amount field is required for each entry.',
            'amount.*.numeric' => 'Amount must be a number.',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
