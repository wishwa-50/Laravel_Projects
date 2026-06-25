<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CommissionForPeriodRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'company_id' => ['required', 'not_in:0', 'exists:companies,id'],
            'employee_id' => ['required', 'not_in:0', 'exists:employees,id'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'commission_type_id' => ['required', 'not_in:0', 'exists:commision_types,id'],
            'sales_unit_qty' => ['required', 'integer', 'min:1'],
            'commission_per_unit' => ['required', 'numeric', 'min:0'],
            'payable_commission_amount' => ['required', 'numeric', 'min:0'],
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
