<?php

namespace Modules\BusinessLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BusinessLoanFacilityWriteOffRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            "facility_code" =>'required|string',
            "customer_code" =>'required|string',
            "name" =>'required|string',
            "nic" =>'required|string',
            "total_current_balance" =>'required|numeric',
            "facility_amount" =>'required|numeric',
            "due_installment_count" =>'required|numeric',
            "over_payment" =>'required|numeric',
            "interest" =>'required|numeric',
            "total_areas_amount" =>'required|numeric',
            "period" =>'required|numeric',
            "total_default" =>'required|numeric',
            "granting_date" =>'required|date',
            "write_off_amount" =>'required|numeric',
            "request_remark" =>'required|string',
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
