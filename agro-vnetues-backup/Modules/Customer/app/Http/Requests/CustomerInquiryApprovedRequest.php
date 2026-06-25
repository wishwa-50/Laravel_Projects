<?php

namespace Modules\Customer\app\Http\Requests;

use App\Rules\NicValidation;
use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class CustomerInquiryApprovedRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'inquiry_id' => 'required|exists:customer_inquiries,id',
            'facility_amount' => 'required|numeric|min:0',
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
