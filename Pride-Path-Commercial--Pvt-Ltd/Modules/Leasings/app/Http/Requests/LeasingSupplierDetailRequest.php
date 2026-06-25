<?php

namespace Modules\Leasings\app\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class LeasingSupplierDetailRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'name'=>'required|string',
            'registration_no'=>'required',
            'address'=>'required|string',
            'occupation_id'=>'nullable|exists:occupations,id',
            // 'income'=>'nullable|string',
            // 'cheque_name'=>'required|string',
        ];
        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['registration_no'] = 'required|unique:leasing_supplier_details,registration_no,' . $this->route('supplier_detail');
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
