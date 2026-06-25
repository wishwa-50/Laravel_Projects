<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BankBranchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $bankBranchId = $this->route('bankBranch'); // Assuming you pass the bank branch ID in the route

        $rules = [
            'bank_branch_code' => [
                'required',
                'numeric',
                'unique:bank_branches,bank_branch_code,' . $bankBranchId . ',id,bank_id,' . $this->bank_id,
            ],
            'bank_id' => [
                'required',
            ],
            'bank_branch_name' => [
                'required',
                'string',
                'max:255',
            ],
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['bank_branch_code'] = 'required';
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
