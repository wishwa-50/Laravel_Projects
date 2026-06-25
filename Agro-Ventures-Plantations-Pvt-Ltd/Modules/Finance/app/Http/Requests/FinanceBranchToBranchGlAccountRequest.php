<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FinanceBranchToBranchGlAccountRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'from_branch_id' => 'required|integer',
            'to_branch_id.*' => [
                'required',
                'integer',
                'different:from_branch_id',
                function ($attribute, $value, $fail) {
                    $fromBranchId = $this->input('from_branch_id');
                    $key = explode('.',$attribute);
                    $gl_id = $this->input('gl_id.'.$key[1]);
                    if ($gl_id) {
                        $exists = DB::table('finance_branch_to_branch_gl_accounts')
                            ->where('from_branch_id', $fromBranchId)
                            ->where('to_branch_id', $value)
                            ->exists();
            
                        if ($exists) {
                            $fail("The To Branch has already been taken for From Branch");
                        }
                    }
                },
            ],
            'gl_id.*' => 'unique:finance_branch_to_branch_gl_accounts,gl_id',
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
