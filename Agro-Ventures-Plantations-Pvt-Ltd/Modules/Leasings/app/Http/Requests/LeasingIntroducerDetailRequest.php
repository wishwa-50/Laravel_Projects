<?php

namespace Modules\Leasings\app\Http\Requests;

use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class LeasingIntroducerDetailRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'customer_code'=>'required|exists:customers,code',
            'facility_code'=>'required',
            'nic'=>'required',
            'dob'=>'required',
            // 'address'=>'required|string',
            'mobile_phone'=>'nullable|string', new PhoneNumber,
            'land_phone'=>'nullable|string', new PhoneNumber,
            'remark'=>'nullable|string',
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
