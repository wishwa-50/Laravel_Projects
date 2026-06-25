<?php

namespace Modules\Admin\app\Http\Requests;

use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class VehicleValuationCompaniesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules =[
            'br_no' =>'required|unique:vehicle_valuation_companies,br_no',
            'company_name' =>'required',
            'contact_person' =>'required|max:100',
            'address' =>'required|max:255',
            'mobile_no' =>['required', new PhoneNumber, 'unique:vehicle_valuation_companies,mobile_no'],
            'landline_no' =>['required', new PhoneNumber],
            'remark' =>'required|max:500',
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['br_no'] = 'required|unique:vehicle_valuation_companies,br_no,' . $this->route('vehicle_valuation_company');
            $rules['mobile_no'] = ['required', new PhoneNumber, 'unique:vehicle_valuation_companies,mobile_no,'. $this->route('vehicle_valuation_company')];
        }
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
