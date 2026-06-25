<?php

namespace Modules\GroupLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GroupLoanPaymtCancelApprovalRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'payment_cancel_id' => 'required',
            'approved_user_remark' => 'required',
            'cashier_id' => 'required|exists:cashiers,id',
            'user_id' => 'required|exists:users,id',
            'cash_in_hand' => 'required',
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
