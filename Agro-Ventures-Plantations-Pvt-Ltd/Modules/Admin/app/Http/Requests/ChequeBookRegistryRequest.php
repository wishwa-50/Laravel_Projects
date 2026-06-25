<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChequeBookRegistryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'bank_id' => 'required|exists:banks,id',
            'bank_branch_id' => 'required|exists:bank_branches,id',
            'account_id' => 'required|exists:bank_accounts,id',
            'start_cheque_no' => 'required|unique:cheque_book_registries,cheque_no,NULL,id,account_id,' . $this->input('account_id'),
            'no_of_cheques' => 'required|not_in:0',
        ];


        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            // If it is, then 'no_of_cheques' is not required for update
            $rules['no_of_cheques'] = '';
        } else {
            // If it's not, then 'no_of_cheques' is required for creation
            $rules['no_of_cheques'] = 'required';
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
