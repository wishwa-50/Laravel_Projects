<?php

namespace Modules\Admin\app\Http\Requests;

use App\Rules\NIC;
use App\Rules\PhoneNumber;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class SeizerRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'nic_pass_dl_br' => ['required', 'string', 'max:12', 'min:9', new NIC(), 'unique:seizers,nic_pass_dl_br'],
            'name' => 'required',
            'address' => 'required',
            'mobile_no' => [
                'required',
                'unique:seizers,mobile_no',
                new PhoneNumber()
            ],
            'landline_no' => [
                'required',
                'unique:seizers,landline_no',
                new PhoneNumber()
            ],
            'remark' => 'required'
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['nic_pass_dl_br']  =  [
                'required',
                'string',
                'max:12',
                'min:9',
                'unique:seizers,nic_pass_dl_br,' . $this->route('seizer'),
                new NIC()
            ];
            $rules['mobile_no'] = ['required', 'unique:seizers,mobile_no,' . $this->route('seizer'), new PhoneNumber];
            $rules['landline_no'] = ['required', 'unique:seizers,landline_no,' . $this->route('seizer'), new PhoneNumber];
        }

        return  $rules;
    }
}
