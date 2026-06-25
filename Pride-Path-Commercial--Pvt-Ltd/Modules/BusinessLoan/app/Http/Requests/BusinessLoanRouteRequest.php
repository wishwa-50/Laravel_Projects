<?php

namespace Modules\BusinessLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BusinessLoanRouteRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'route_name' => 'required|unique:business_loan_routes,route_name',
            'branch' => 'required', 'exists:branches,id',
            'village_from' => 'required', 'exists:villages,id',
            'village_to' => 'required', 'exists:villages,id',
            'fdo_id' => 'required', 'exists:users,id',
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['route_name'] = 'required|unique:business_loan_routes,route_name,' . $this->route('business_loan_route');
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
