<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScheduledPaymentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'supplier_id' => 'nullable|exists:finance_suppliers,id',
            'description' => 'required|string|max:255',
            'frequency' => 'required|in:daily,weekly,monthly,yearly',
            'start_date' => 'required|date',
            'expiry_date' => 'nullable|date|after_or_equal:start_date',
            'is_variable' => 'required|boolean',
            'payment_amount' => 'required|numeric',
            'to_branch_id.*' => 'nullable|exists:branches,id',
            'debit_gl_id.*' => 'nullable|exists:finance_charts_of_accounts,id',
            'amount.*' => 'required|numeric',
            'reference.*' => 'nullable|string|max:255',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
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
