<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CashierDelimitationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'count.*' => ['required'],
            'cash_blance.*' => ['required'],
            'value.*' => ['required'],
            'total_payments' => ['required'],
            'total_cash_in_hand' => ['required'],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function messages()
    {
        return [
            'count.*.required' => 'The count field is required.',
            'cash_blance.*.required' => 'The cash blance is required.',
            'value.*.required' => 'The value is required.',
        ];
    }
}
