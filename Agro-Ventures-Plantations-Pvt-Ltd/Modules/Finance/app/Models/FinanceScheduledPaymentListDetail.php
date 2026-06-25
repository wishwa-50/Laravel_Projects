<?php

namespace Modules\Finance\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Admin\app\Models\Branch;

class FinanceScheduledPaymentListDetail extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'scheduled_payment_list_id',
        'to_branch_id',
        'debit_gl_id',
        'amount',
        'reference',
    ];

    public function scheduled_payment_list()
    {
        return $this->belongsTo(FinanceScheduledPaymentList::class, 'scheduled_payment_list_id');
    }

    public function to_branch()
    {
        return $this->belongsTo(Branch::class, 'to_branch_id');
    }

    public function debit_gl()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'debit_gl_id');
    }
    
}
