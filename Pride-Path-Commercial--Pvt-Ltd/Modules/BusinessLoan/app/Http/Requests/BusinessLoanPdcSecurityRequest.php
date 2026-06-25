<?php

namespace Modules\BusinessLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\BusinessLoan\app\Models\BusinessLoanLoanCode;
use Modules\BusinessLoan\app\Models\BusinessLoanPdcSecurity;

class BusinessLoanPdcSecurityRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $leasingPDCSecurityId = $this->route('bl_pdc_security');
        $rules = [
            'loan_code' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($leasingPDCSecurityId) {
                    $facilityCodeId = BusinessLoanLoanCode::where('facility_code', $value)->pluck('id')->first();

                    if (!$facilityCodeId) {
                        $fail('The facility code is invalid.');
                    } else {
                        $query = BusinessLoanPdcSecurity::where('facility_code_id', $facilityCodeId);

                        if (!is_null($leasingPDCSecurityId)) {
                            $query->where('id', '!=', $leasingPDCSecurityId);
                        }

                        if ($query->exists()) {
                            $fail('The facility code has already been taken.');
                        }
                    }
                },
            ],
            'type' => 'required|in:cheque,cr_book,deed',
            'reference_details' => 'required|string|max:1000',
        ];

        switch ($this->input('type')) {
            case 'cheque': {
                    $rules = array_merge($rules, [
                        'cheque_status' => 'sometimes|string|in:blank,dated',
                        'cheque_no' => 'required|numeric',
                        'bank_id' => 'required|string|max:255',
                        'cheque_date' => 'required|date',
                        'ownership' => 'required|in:own,guarantor,third-party',
                    ]);
                    break;
                }
            case 'cr_book': {
                    $rules = array_merge($rules, [
                        'book_date' => 'required|date',
                    ]);
                    break;
                }
        }
        return $rules;
    }
    public function messages(): array
    {
        return [
            'loan_code.required' => 'Facility Code is required.',
            'loan_code.string' => 'Facility Code must be a string.',
            'loan_code.max' => 'Facility Code may not be greater than 255 characters.',
            'type.required' => 'Type is required.',
            'type.in' => 'Type must be one of: cheque, cr_book, deed.',
            'book_date.required' => 'Book Date is required.',
            'book_date.date' => 'Book Date must be a valid date.',
            'reference_details.required' => 'Reference Details are required.',
            'reference_details.string' => 'Reference Details must be a string.',
            'reference_details.max' => 'Reference Details may not be greater than 1000 characters.',
            'cheque_no.required' => 'Cheque No. is required when type is cheque.',
            'cheque_no.numeric' => 'Cheque No. must be a number.',
            'bank_id.required' => 'Bank is required when type is cheque.',
            'bank_id.string' => 'Bank must be a string.',
            'bank_id.max' => 'Bank may not be greater than 255 characters.',
            'cheque_date.required' => 'Cheque Date is required when type is cheque.',
            'cheque_date.date' => 'Cheque Date must be a valid date.',
            'ownership.required' => 'Ownership is required when type is cheque.',
            'ownership.in' => 'Ownership must be one of: own, guarantor, third-party.',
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
