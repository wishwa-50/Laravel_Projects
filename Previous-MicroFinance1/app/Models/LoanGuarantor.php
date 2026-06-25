<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanGuarantor extends Model
{
    use SoftDeletes;
    protected $table = 'loan_guarantor';
    protected $primaryKey = 'idloan_guarantor';
    public $timestamps = false; // The SQL schema didn't have timestamp columns like created_at/updated_at, just checking if I should enable them? The SQL didn't have them. I will assume no timestamps for now based on strict SQL adherence.

    protected $fillable = [
        'customer_loan_id',
        'customer_id',
        'routs_id',
        'center_id',
        'groups_id',
        'type',
    ];

    public function customerLoan()
    {
        return $this->belongsTo(CustomerLoan::class, 'customer_loan_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function route()
    {
        return $this->belongsTo(Route::class, 'routs_id', 'id');
    }

    public function center()
    {
        return $this->belongsTo(Center::class, 'center_id', 'id');
    }

    public function group()
    {
        return $this->belongsTo(Group::class, 'groups_id', 'id');
    }
}
