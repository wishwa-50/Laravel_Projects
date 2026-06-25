<?php

namespace App\Traits;

trait NICDecoder
{
    public function monthAndDate($temp)
    {
        $month = 0;
        $day = 0;
        if ($temp <= 31) {
            $month = 1;
            $day = $temp;
        } elseif ($temp <= 60) {
            $month = 2;
            $day = $temp - 31;
        } elseif ($temp <= 91) {
            $month = 3;
            $day = $temp - 60;
        } elseif ($temp <= 121) {
            $month = 4;
            $day = $temp - 91;
        } elseif ($temp <= 152) {
            $month = 5;
            $day = $temp - 121;
        } elseif ($temp <= 182) {
            $month = 6;
            $day = $temp - 152;
        } elseif ($temp <= 213) {
            $month = 7;
            $day = $temp - 182;
        } elseif ($temp <= 244) {
            $month = 8;
            $day = $temp - 213;
        } elseif ($temp <= 274) {
            $month = 9;
            $day = $temp - 244;
        } elseif ($temp <= 305) {
            $month = 10;
            $day = $temp - 274;
        } elseif ($temp <= 335) {
            $month = 11;
            $day = $temp - 305;
        } elseif ($temp <= 366) {
            $month = 12;
            $day = $temp - 335;
        }
        return [$month, $day];
    }

    public function NIC_Decoder($nic)
    {
        $result = [];

        // Remove any non-numeric characters (except 'v' or 'V')
        $nic = preg_replace('/[VvXx]$/', '', $nic);
        if (strlen($nic) != 9 && strlen($nic) != 12) {
            return response()->json(['message' => 'Wrong NIC'], 500);
        }

        if (strlen($nic) == 9) {
            $year = 1900 + intval(substr($nic, 0, 2));
            $temp = intval(substr($nic, 2, 3));
        } elseif (strlen($nic) == 12) {
            $year = intval(substr($nic, 0, 4));
            $temp = intval(substr($nic, 4, 3));
        }

        if ($temp > 500) {
            $gender = 'female';
            $temp -= 500;
        } else {
            $gender = 'male';
        }

        list($month, $day) = $this->monthAndDate($temp);

        // Format the date of birth
        $result = sprintf('%04d-%02d-%02d', $year, $month, $day);

        return response()->json(['data' => $result], 200);
    }
}
