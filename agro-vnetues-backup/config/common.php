<?php

return [
    'bank_account_types' => [
        ['id' => 'current', 'name' => 'current'],
        ['id' => 'saving', 'name' => 'saving'],
    ],
    'places' => [
        ['id' => 'office', 'name' => 'Office'],
        ['id' => 'field', 'name' => 'Field'],
    ],
    'hr' => [
        'day_working_hours' => 8,
        'monthly_working_days' => 24,
        'month_working_hours' => 192,
        'day_inactive_hours' => 1,
        'overtime_lower_limit' => 0.5,
        'late_lower_limit' => 0.5,
        'overtime_rate' => 1.5,
        'holiday_rate' => 2,
        'offday_rate' => 2,
        'month_end_schedule_date' => "10",
        'salary_cal_date' => 1,
    ],
];
