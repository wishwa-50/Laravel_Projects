<?php

namespace Modules\Leasings\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use Illuminate\Foundation\Http\FormRequest;

class LeasingVehicleDetailsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'facility_code'=>'required|string|exists:leasing_loan_codes,facility_code',
            'customer_code'=>'required|string|exists:customers,code',
            'type_id'=>'required|exists:vehicle_types,id',
            'make_id'=>'required|exists:vehicle_makes,id',
            'model_id'=>'required|exists:vehicle_models,id',
            'vehicle_status'=>'required',
            'engine_cc'=>'required|string',
            'chassis_no'=>'required|string',
            'manufacturing_year'=>'required',new IntegerOrFloat,
            'color'=>'required',
            'usage'=>'required|string',
            'country_of_origin'=>'required|string',
            'body_type'=>'required|string',
            'equipment'=>'required|string',
            'registered_year'=>'required',new IntegerOrFloat,
            'valuation_company_id'=>'required|exists:vehicle_valuation_companies,id',
            'insurance_company_id'=>'required|exists:insurance_companies,id',
            'insurance_amount'=>'required',new IntegerOrFloat,
            'insurance_premium'=>'required',new IntegerOrFloat,
            'starting_date'=>'required',new IntegerOrFloat,
            'registered_no'=>'required|string',
            'expiry_date'=>'required',
            'supplier_id'=>'required',
            'supplier_rno'=>'required',
            'photo1'=>'required|image|max:3072|mimes:jpeg,png,jpg',
            'photo2'=>'required|image|max:3072|mimes:jpeg,png,jpg',
            'photo3'=>'required|image|max:3072|mimes:jpeg,png,jpg',
            'photo4'=>'required|image|max:3072|mimes:jpeg,png,jpg',
            'photo5'=>'required|image|max:3072|mimes:jpeg,png,jpg',
            'photo6'=>'required|image|max:3072|mimes:jpeg,png,jpg',
            'photo9'=> 'nullable|image|max:3072|mimes:jpeg,png,jpg',
            'photo10'=> 'nullable|image|max:3072|mimes:jpeg,png,jpg',
            'valuation_report'=>'required|image|max:3072|mimes:jpeg,png,jpg',
            'cr_copy'=>'nullable|image|max:3072|mimes:jpeg,png,jpg',
            'deletion_copy'=>'nullable|image|max:3072|mimes:jpeg,png,jpg',
            'revenue_license'=>'nullable|image|max:3072|mimes:jpeg,png,jpg',
            'supp_inv'=>'nullable|image|max:3072|mimes:jpeg,png,jpg',

        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['photo1'] = 'image|max:3072|mimes:jpeg,png,jpg,'.$this->route('vehicle_detail');
            $rules['photo2'] = 'image|max:3072|mimes:jpeg,png,jpg,'.$this->route('vehicle_detail');
            $rules['photo3'] = 'image|max:3072|mimes:jpeg,png,jpg,'.$this->route('vehicle_detail');
            $rules['photo4'] = 'image|max:3072|mimes:jpeg,png,jpg,'.$this->route('vehicle_detail');
            $rules['photo5'] = 'image|max:3072|mimes:jpeg,png,jpg,'.$this->route('vehicle_detail');
            $rules['photo6'] = 'image|max:3072|mimes:jpeg,png,jpg,'.$this->route('vehicle_detail');
            $rules['valuation_report'] = 'image|max:3072|mimes:jpeg,png,jpg,'.$this->route('vehicle_detail');
            $rules['cr_copy'] = 'image|max:3072|mimes:jpeg,png,jpg,'.$this->route('vehicle_detail');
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
