<?php

namespace Modules\Leasings\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;


class LeasingDataSheetRequest extends Request
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'bank_id' => 'required,exists:banks,id',
            'detail_id' => 'required,exists:bank_accounts,id',
        ];
    }

    public function messages()
    {
        return [
            'bank_id.required' => 'Bank is required.',
            'detail_id.required' => 'Bank Account is required.'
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
