<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DueSkip extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $fillable = [
        'date_time',
        'skip_type',
        'skip_type_value',
        'reason',
        'skip_method',
        'status',
        'requested_by',
        'requested_at',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
        'rejected_note',
        'affected_loan_count',
        'apply_token',
        'applied_at',
        'loan_count',
        'installment_count',
    ];

    public function customDates()
    {
        return $this->hasMany(CostomizedSkipDate::class);
    }

    public function installmentSkips()
    {
        return $this->hasMany(InstallmentSkip::class);
    }
}
