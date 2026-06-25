<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Modules\BusinessLoan\app\Models\BusinessLoanDetails;
use Modules\Customer\app\Models\Customer;

class FacilityValidCode implements Rule
{
    public function passes($attribute, $value)
    {
        return BusinessLoanDetails::where('facility_code', $value)->exists();
    }

    public function message()
    {
        return 'The selected : Facility code is invalid.';
    }
}

