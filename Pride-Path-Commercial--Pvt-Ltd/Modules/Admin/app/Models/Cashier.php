<?php

namespace Modules\Admin\app\Models;

use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\Database\factories\CashierFactory;
use Modules\Finance\app\Models\FinanceChartOfAccount;

class Cashier extends Model
{
    use HasFactory,UserActivityLogger ,SoftDeletes;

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

    protected $table = 'cashiers';

    /**
     * Get the user that owns the Cashier
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user that owns the Cashier
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    /**
     * Get all of the comments for the Cashier
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function gl_account(): BelongsTo
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id', 'id');
    }

    /**
     * Get all of the comments for the Cashier
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(CashierHasUser::class, 'cashier_id', 'id');
    }
}
