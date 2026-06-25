<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleModelRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'vehicle_model' => 'required|unique:vehicle_models,vehicle_model',
            'vehicle_make_id' => 'required|exists:vehicle_makes,id',
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['vehicle_model'] = 'required|unique:vehicle_models,vehicle_model,' . $this->route('vehicle_model');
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
