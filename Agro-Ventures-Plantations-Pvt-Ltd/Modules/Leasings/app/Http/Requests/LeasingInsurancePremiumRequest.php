<?php

namespace Modules\Leasings\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LeasingInsurancePremiumRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'facility_id' => 'nullable|exists:leasing_facility_details,id',
            'vehicle_detail_id' => 'nullable|exists:leasing_vehicle_details,id',
            'insurance_company_id' => 'required|exists:insurance_companies,id',
            'insurance_amount' => 'required|numeric|min:0|max:999999999999.99',
            'insurance_premium' => 'required|numeric|min:0|max:999999999999.99',
            'starting_date' => 'required|date|before_or_equal:expiry_date',
            'expiry_date' => 'required|date|after_or_equal:starting_date',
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
