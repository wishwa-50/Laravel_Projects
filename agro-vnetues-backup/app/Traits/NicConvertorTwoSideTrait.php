<?php

namespace App\Traits;

trait NicConvertorTwoSideTrait
{
    public function nicConvertorTwoSide($nic)
    {
        try {
            if (strlen($nic) == 12) {
                $lastFourDigits = substr($nic, -4);
                $firstFourDigits = substr($nic, 0, 4);
                $middleThreeDigits = substr($nic, 4, 3);

                $nic = substr($firstFourDigits, -2) . $middleThreeDigits . $lastFourDigits . 'V';

                return ['nic' => $nic, 'message' => 'Old'];
            } else {
                $firstTwoDigits = substr($nic, 0, 2);
                $middleThreeDigits = substr($nic, 2, 3) . '0';;
                $lastFourDigits = substr($nic, 5, 4);

                $nic = '19' . $firstTwoDigits . $middleThreeDigits . $lastFourDigits;

                return ['nic' => $nic, 'message' => 'New'];
            }
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }
}
