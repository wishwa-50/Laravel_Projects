<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanGuarantor extends Model
{
    use SoftDeletes;
    protected $table = 'loan_guarantors';
    protected $primaryKey = 'id';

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
