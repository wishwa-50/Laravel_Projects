<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\Leasings\app\Models\LeasingsFacilityDetails;

class LeasingFacilityValidCode implements Rule
{
    public function passes($attribute, $value)
    {
        return LeasingsFacilityDetails::where('facility_code', $value)->exists();
    }

    public function message()
    {
        return 'The selected : Facility code is invalid.';
    }
}
