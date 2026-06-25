<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleTypeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {

        $rules = [
            'vehicle_type' => 'required|unique:vehicle_types,vehicle_type',
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['vehicle_type'] = 'required|unique:vehicle_types,vehicle_type,' . $this->route('vehicle_type');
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
