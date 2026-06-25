<?php

namespace Modules\GroupLoan\app\Rules;

use Illuminate\Contracts\Validation\Rule;
use Modules\GroupLoan\app\Models\GroupLoanLoanCode;

class GroupLoanFacilityValidCode implements Rule
{
    public function passes($attribute, $value)
    {
        return GroupLoanLoanCode::where('facility_code', $value)->exists();
    }

    public function message()
    {
        return 'The selected : Facility code is invalid.';
    }
}

