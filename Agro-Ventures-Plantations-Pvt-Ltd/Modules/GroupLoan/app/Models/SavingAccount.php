<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Customer\app\Models\Customer;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\GroupLoan\Database\factories\SavingAccountFactory;

class SavingAccount extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'account_number',
        'customer_id',
        'product_id',
        'initial_deposit_amount',
        'minimum_balance',
        'interest_rate',
        'account_type',
        'opening_date',
        'gl_id',
        'interest_gl_id',
        'status',
        'approved_user_remark',
        'rejected_user_remark',
        'closed_remark',
        'created_by',
        'updated_by',
        'deleted_by',
        'approved_by',
        'last_printed_date',
        'rejected_by',
        'closed_by',
        'branch_id'
    ];
    protected $table = 'saving_accounts';
    protected $appends = ['current_balance'];
    /**
     * Get the user that owns the SavingAccount
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    /**
     * Get the user that owns the SavingAccount
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function approved_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }
    /**
     * Get the user that owns the SavingAccount
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(SavingProduct::class, 'product_id', 'id');
    }

    /**
     * Get the user that owns the SavingAccount
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    /**
     * Get the user that owns the SavingAccount
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }
    /**
     * Get all of the comments for the SavingAccount
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(SavingAccountTransaction::class, 'account_id', 'id');
    }

    public function gl_account(): BelongsTo
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id', 'id');
    }

    public function getCurrentBalanceAttribute()
    {
        $totalCredit = $this->transactions()->sum('credit');
        $totalDebit = $this->transactions()->sum('debit');
        return $totalCredit - $totalDebit;
    }
}
