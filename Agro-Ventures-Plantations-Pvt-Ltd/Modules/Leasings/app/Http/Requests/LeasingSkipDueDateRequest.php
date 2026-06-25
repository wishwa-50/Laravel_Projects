<?php

namespace Modules\Leasings\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use App\Rules\ValidCustomerCode;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Leasings\app\Rules\LeasingFacilityValidCode;

class LeasingSkipDueDateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    { $rules = [
        'facility_code' => [
            'required',new LeasingFacilityValidCode
        ],
        'customer_code' => ['required', new ValidCustomerCode],
        'facility_amount' => ['required', new IntegerOrFloat],
        'current_due_date' => 'required',
        'next_due_date'=>'required',
        'reason' => 'required',
    ];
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
