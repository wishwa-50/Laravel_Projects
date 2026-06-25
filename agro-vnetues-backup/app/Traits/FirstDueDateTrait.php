<?php

namespace App\Traits;

trait FirstDueDateTrait
{

    public function get_first_due_date($repayment_type, $grunting_date)
    {

        switch ($repayment_type) {
            case "weekly":
                $period_increment = 'week';
                break;
            case "monthly":
                $period_increment = 'month';
                break;
            case "by_weekly":
                $period_increment = '2 weeks';
                break;
            case "daily":

                $period_increment = 'day';
                break;
            default:
                throw new \Exception("Invalid repayment type");
        }
        if ($repayment_type == 'by_weekly') {
            $first_due_date = $grunting_date->copy()->addWeeks(2);
        } else {
            $first_due_date = $grunting_date->copy()->add(1, $period_increment);
        }

        return $first_due_date->format('Y-m-d');
    }
}
