<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceFixedAssetDisposal extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    protected $table = 'finance_fixed_asset_disposals';

    protected $fillable = [
        'fixed_asset_id',
        'disposal_date',
        'disposal_amount',
        'disposal_type',
        'disposal_reason',
        'bank_id',
        'bank_account_id',
        'sold_method',
        'sold_gl_id',
        'donation_expense_gl_id',
        'loss_on_disposal_gl_id',
        'approve_status',
        'ref_no',
        'created_by',
        'updated_by',
        'deleted_by',
        'approved_by',
        'rejected_by',
        'approved_at',
        'rejected_at',
    ];

    public function fixedAsset()
    {
        return $this->belongsTo(FinanceFixedAsset::class, 'fixed_asset_id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function soldGl()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'sold_gl_id');
    }

    public function donationExpenseGl()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'donation_expense_gl_id');
    }

    public function lossOnDisposalGl()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'loss_on_disposal_gl_id');
    }

    public function created_user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejected_user()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }
}
