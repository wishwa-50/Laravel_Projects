<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserDetailsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            //Users
            'email'=>'required|email'.$this->id,//|unique:users',
            'avatar'=>'image|mimes:jpeg,png,jpg|max:2048',
            'name_with_initials'=>'required',
            'password' => 'required|min:8|confirmed',
            'roles'=>'required',
            //User Details
            'full_name'=>'required|min:3|max:500',
            'nic'=>'required|min:10|max:12',//|unique:users',
            'contact_no'=>['required', new PhoneNumber],
            'dob'=>'required',
            'address'=>'required',
            'designation_id'=>'required',
            'joining_date'=>'required',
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
