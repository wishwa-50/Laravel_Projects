<?php

namespace Modules\GroupLoan\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use Illuminate\Foundation\Http\FormRequest;
use Modules\GroupLoan\app\Rules\GroupLoanFacilityValidCode;

class SettlementAndRebateApprovalRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'approved_remark' => ['required'],
            'data_id' => ['required'],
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
