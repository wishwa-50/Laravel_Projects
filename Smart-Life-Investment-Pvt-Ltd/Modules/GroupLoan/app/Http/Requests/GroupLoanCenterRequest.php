<?php

namespace Modules\GroupLoan\app\Http\Requests;

use App\Rules\PhoneNumber;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class GroupLoanCenterRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $branchId = $this->input('branch_id');

        // Optionally get the center ID if you're updating an existing record
        $centerId = $this->route('center_id');
        return [
            'branch_id' => 'required|exists:branches,id',
            'center_code' => [
                'required',
            ],
            'village_id' => 'required|exists:villages,id',
            'center_name' => 'required|string|max:255',
            'fdo_id' => 'required|exists:users,id',
            'contact_no' => ['required', 'string', new PhoneNumber()],
            'leader_id' => 'required|exists:customers,id',
            'center_day' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'center_time' => 'required|date_format:H:i',
            'lan' => 'required|numeric|between:-90,90',
            'long' => 'required|numeric|between:-180,180',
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
