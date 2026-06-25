<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinancePettyCashFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinancePettyCash extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'finance_petty_cash';

    protected $fillable = [
        'from_branch_id',
        'voucher_no',
        'branch_id',
        'petty_cash_gl_id',
        'gl_id',
        'reference',
        'description',
        'amount',
        'is_remberse',
        'ref_no',
        'created_by',
        'created_date',
        'updated_by',
        'updated_date',
        'approved_by',
        'approved_date',
        'rejected_by',
        'rejected_date',
        'deleted_by',
        'remberse_by',
        'remberse_date',
    ];

    public function gl_account()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id');
    }

    public function from_branch()
    {
        return $this->belongsTo(Branch::class, 'from_branch_id');
    }

    public function petty_cash()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'petty_cash_gl_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejected_user()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function reimburse_user()
    {
        return $this->belongsTo(User::class, 'remberse_by');
    }

    public static function voucherNo($branch_id)
    {
        $count = self::where('branch_id', $branch_id)->max('voucher_no');
        $voucher_no = $count + 1;
        return $voucher_no;
    }
}
