<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SectorRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'main_sector_id' => 'required|string|max:10|exists:business_categories,id',
            'sector' => 'required|string|max:250',
            'sub_sector_id' => 'required|exists:business_sub_categories,id',
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['sector'] = 'required|string|max:250|unique:sectors,sector,' . $this->route('sector');
        } else {
            $rules['sector'] = 'required|string|max:250|unique:sectors,sector';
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
