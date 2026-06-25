<?php

namespace Modules\Customer\app\Traits;
use Illuminate\Support\Str;

trait ConvertName
{
    function convertToInitials($fullName)
    {
        // Split the full name into an array of words
        $nameParts = explode(' ', $fullName);

        // Extract the first character of each word as initials
        $initials = array_map(function ($word) {
            return Str::upper(Str::substr($word, 0, 1));
        }, $nameParts);

        // Join the initials into a string
        $initialsString = implode('', $initials);

        // Remove the last character from the initials string
        $initialsString = substr($initialsString, 0, -1);

        // Join the initials and last name into a string
        return $initialsString . ' ' . end($nameParts);
    }
}
