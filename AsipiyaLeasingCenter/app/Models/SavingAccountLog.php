<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SavingAccountLog extends Model
{
    use SoftDeletes;

    protected $table = 'saving_account_logs';

    // ✅ Your real PK
    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'date_time',
        'type',
        'type_id',
        'description',
        'credit',
        'debit',
        'balance',
        'customer_saving_account_id',
        'created_by',
    ];

    public function account()
    {
        return $this->belongsTo(
            CustomerSavingAccount::class,
            'customer_saving_account_id',
            'id'
        );
    }
}