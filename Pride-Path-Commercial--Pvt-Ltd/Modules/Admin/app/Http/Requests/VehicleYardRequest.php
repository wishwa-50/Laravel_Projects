<?php

namespace Modules\Admin\app\Http\Requests;

use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class VehicleYardRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules =[
            'user_id' =>'required|exists:users,id',
            'province_id' =>'required|exists:provinces,id',
            'district_id' =>'required|exists:districts,id',
            'city_id' =>'required|exists:cities,id',
            'name' =>'required',
            'address' =>'required|max:255',
            'mobile_no' =>['required', new PhoneNumber],
        ];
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
