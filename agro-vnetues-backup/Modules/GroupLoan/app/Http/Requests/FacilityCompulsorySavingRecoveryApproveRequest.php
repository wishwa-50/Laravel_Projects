<?php

namespace Modules\GroupLoan\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use Illuminate\Foundation\Http\FormRequest;
use Modules\GroupLoan\app\Rules\GroupLoanFacilityValidCode;

class FacilityCompulsorySavingRecoveryApproveRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'tranaction_id' => ['required'],
            'approved_comment' => ['required'],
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
