<?php

namespace Modules\Leasings\app\Rules;
use Illuminate\Contracts\Validation\Rule;
use Modules\BusinessLoan\app\Models\BusinessLoanLoanCode;
use Modules\GroupLoan\app\Models\GroupLoanLoanCode;
use Modules\Leasings\app\Models\LeasingLoanCode;

class LeasingFacilityValidCode implements Rule
{
    public function passes($attribute, $value)
    {
        return LeasingLoanCode::where('facility_code', $value)->exists();
    }

    public function message()
    {
        return 'The selected : Facility code is invalid.';
    }
}

