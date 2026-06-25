<?php

namespace App\Http\Requests\FinanceLease;

class SaveLeaseVehicleRequest extends BaseFinanceLeaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     * Insurance fields are handled by SaveLeaseInsuranceRequest.
     */
    public function rules(): array
    {
        return array_merge($this->commonRules(), [
            'vehicle_make_id'   => 'required|exists:vehicle_makes,id',
            'vehicle_model_id'  => 'required|exists:vehicle_models,id',
            'market_value'      => 'required|numeric|min:0',
            'forced_sale_value' => 'required|numeric|min:0',
            'invoice_value'     => 'required|numeric|min:0',
        ]);
    }
}
