<?php

namespace Modules\Customer\app\Http\Requests;

use App\Rules\NicValidation;
use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class CustomerInquiryRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $inquiryId = $this->route('inquiry');
        return [
            'inquiry_type' => 'required|in:business,micro',
            'branch_id' => 'required|exists:branches,id',
            'center_id' => 'nullable|exists:group_loan_centers,id',
            // 'titles_id' => 'required|exists:titles,id',
            'full_name' => 'required|string|max:255',
            // 'gender' => 'required',
            // 'marital_status' => 'required',
            'request_facility_amount' => 'required|numeric|min:0',

            // 'mobile_no' => [
            //     'required',
            //     new PhoneNumber()
            // ],

            // 'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            // 'pdf_file' => 'nullable|file|mimes:pdf|max:2048',
            // 'residential_address' => 'required|string|max:500',

            'nic' => [
                'required',
                'string',
                'max:20',
                new NicValidation()
            ],
            'inquiry_date' => 'required|date',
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
