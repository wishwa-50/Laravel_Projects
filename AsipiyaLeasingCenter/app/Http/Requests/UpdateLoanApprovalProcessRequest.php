<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLoanApprovalProcessRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:45',
            'minimum_loan_amount' => 'nullable|numeric|min:0',
            'maximum_loan_amount' => 'nullable|numeric|min:0|gte:minimum_loan_amount',
            'approval_type' => 'nullable|string|max:45',
        ];
    }
}
