<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cashier extends Model
{
    use HasFactory,SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'code',
        'branch_id',
        'gl_id',
        'status',
        'current_balance',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by',);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function gl_account()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id');
    }

    public function users()
    {
        return $this->hasMany(CashierHasUser::class, 'cashier_id','id');
    }
}

