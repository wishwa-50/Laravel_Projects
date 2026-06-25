<?php

namespace Modules\PersonalLoan\app\Rules;

use Closure;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\PersonalLoan\app\Models\PersonalLoanLoanCode;

class PersonalLoanFacilityValidCode implements Rule
{
    public function passes($attribute, $value)
    {
        return PersonalLoanLoanCode::where('facility_code', $value)->exists();
    }

    public function message()
    {
        return 'The selected : Facility code is invalid.';
    }
}
