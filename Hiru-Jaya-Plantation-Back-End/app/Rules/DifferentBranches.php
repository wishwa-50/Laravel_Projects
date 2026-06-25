<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class DifferentBranches implements Rule
{
    public function passes($attribute, $value)
    {
        // The other field can be accessed through request()
        $fromBranch = request('from_branch');
        $toBranch = request('to_branch');

        // Ensure the branches are different
        return $fromBranch !== $toBranch;
    }

    public function message()
    {
        return 'The from branch and to branch must be different.';
    }
}
