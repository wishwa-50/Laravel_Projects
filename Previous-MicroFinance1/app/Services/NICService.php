<?php

namespace App\Services;

use Carbon\Carbon;
use Exception;

class NICService
{
    /**
     * Regex for Old NIC (9 digits + V/X)
     */
    private const REGEX_OLD = '/^[0-9]{9}[vVxX]$/';

    /**
     * Regex for New NIC (12 digits)
     */
    private const REGEX_NEW = '/^[0-9]{12}$/';

    /**
     * Check if NIC is Old format
     */
    public function isOldNic(string $nic): bool
    {
        return preg_match(self::REGEX_OLD, $nic) === 1;
    }

    /**
     * Check if NIC is New format
     */
    public function isNewNic(string $nic): bool
    {
        return preg_match(self::REGEX_NEW, $nic) === 1;
    }

    /**
     * Convert Old NIC to New NIC format
     * Structure: 19 + (YY) + (DDD) + 0 + (XXXX)
     */
    public function convertToNew(string $nic): string
    {
        if (!$this->isOldNic($nic)) {
            throw new Exception("Invalid Old NIC format.");
        }

        // Logic: 991234567V -> 199912304567
        // Digits: 0-1 (YY), 2-4 (DDD), 5-8 (XXXX)
        $yy = substr($nic, 0, 2);
        $ddd = substr($nic, 2, 3);
        $xxxx = substr($nic, 5, 4);

        return '19' . $yy . $ddd . '0' . $xxxx;
    }

    /**
     * Extract details from NIC
     * Returns array with: birth_year, birth_date, gender, age, type
     */
    public function getDetails(string $nic): array
    {
        $cleanNic = trim($nic);
        $type = 'new';
        $workingNic = $cleanNic;

        if ($this->isOldNic($cleanNic)) {
            $type = 'old';
            $workingNic = $this->convertToNew($cleanNic);
        } elseif (!$this->isNewNic($cleanNic)) {
            throw new Exception("Invalid NIC format.");
        }

        // Now we have 12 digits: YYYY DDD 0 XXXX
        // YYYY: 0-3
        // DDD: 4-6
        $year = (int) substr($workingNic, 0, 4);
        $dayOfYear = (int) substr($workingNic, 4, 3);

        $gender = 'Male';
        if ($dayOfYear > 500) {
            $gender = 'Female';
            $dayOfYear -= 500;
        }

        // Validation for day of year
        // Leap years considered by Carbon, but broadly:
        if ($dayOfYear < 1 || $dayOfYear > 366) {
            throw new Exception("Invalid Day of Year in NIC.");
        }

        // Create Date Object
        // Sri Lankan NIC logic treats every year as a leap year (Feb has 29 days in the lookup table).
        // If the birth year is NOT a leap year, and the day count is > 60 (after Feb 29),
        // we must subtract 1 day to align with the actual calendar (which lacks Feb 29).
        $isLeap = Carbon::createFromDate($year, 1, 1)->isLeapYear();

        if (!$isLeap && $dayOfYear > 60) {
            $dayOfYear--;
        }

        try {
            // Carbon addDays(0) adds 0 days to Jan 1st -> Jan 1st.
            // If dayOfYear is 1 (Jan 1), we add 0. -> ($dayOfYear - 1)
            $dob = Carbon::createFromDate($year, 1, 1)->addDays($dayOfYear - 1);
        } catch (Exception $e) {
            throw new Exception("Invalid Date calculation.");
        }

        // Strict check:
        // After adjustment, the year should still match.
        // E.g. 367 in non-leap (invalid) -> 366 -> Dec 32 (next year) -> Error
        if ($dob->year !== $year) {
            throw new Exception("Invalid Day of Year for the given year.");
        }

        return [
            'formatted_nic' => $workingNic,
            'original_nic' => $nic,
            'type' => $type,
            'birth_year' => $year,
            'birth_date' => $dob->format('Y-m-d'),
            'gender' => $gender,
            'age' => $dob->age,
            'day_of_year' => $dayOfYear // Original adjusted day
        ];
    }
}
