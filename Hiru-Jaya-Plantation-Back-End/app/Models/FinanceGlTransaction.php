<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceGlTransaction extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'gl_id',
        'branch_id',
        'reference_no',
        'description',
        'transaction_type',
        'transaction_category',
        'transaction_amount',
        'transaction_date',
        'status',
        'reconcilied',
        'cheque_no',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function gl_account()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public static function maxReferenceNo()
    {
        return self::max('reference_no');
    }

    public static function approvedGlAmount($id)
    {
        $dr_amount = self::where([['gl_id', $id], ['transaction_type', 'DR'], ['status', 1]])->sum('transaction_amount');
        $cr_amount = self::where([['gl_id', $id], ['transaction_type', 'CR'], ['status', 1]])->sum('transaction_amount');

        $gl_amount = $dr_amount - $cr_amount;

        return $gl_amount;
    }
}
