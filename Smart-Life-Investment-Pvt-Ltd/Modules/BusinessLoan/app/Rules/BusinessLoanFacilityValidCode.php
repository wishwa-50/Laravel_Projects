<?php

namespace Modules\BusinessLoan\app\Rules;
use Illuminate\Contracts\Validation\Rule;
use Modules\BusinessLoan\app\Models\BusinessLoanLoanCode;
use Modules\GroupLoan\app\Models\GroupLoanLoanCode;

class BusinessLoanFacilityValidCode implements Rule
{
    public function passes($attribute, $value)
    {
        return BusinessLoanLoanCode::where('facility_code', $value)->exists();
    }

    public function message()
    {
        return 'The selected : Facility code is invalid.';
    }
}

