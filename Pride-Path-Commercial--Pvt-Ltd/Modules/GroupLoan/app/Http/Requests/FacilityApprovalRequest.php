<?php

namespace Modules\GroupLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FacilityApprovalRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'comment' => ['required', 'string'],
        ];

        if ($this->has('transfer_to_final_approval')) {
            $rules['transfer_to_final_approval'] = ['required', 'in:1,0'];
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

    public function messages(): array
    {
        return [
            'transfer_to_final_approval.required' => 'The Transfer To Final Approval field is required.',
            'transfer_to_final_approval.in' => 'The Transfer To Final Approval field must be Yes or No.',
        ];
    }

}
