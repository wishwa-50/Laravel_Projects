<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApprovalLimitsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'role_id' => ['required','exists:roles,id','unique:approval_limits,role_id,'.$this->route('loan_approval_limit')],
            'approve_limit' => ['required','min:1','numeric']
        ];
    }
    public function messages()
    {
        return [
            'role_id.unique' => 'This role already has approval limits.',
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
