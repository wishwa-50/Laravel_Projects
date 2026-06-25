<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\GroupLoan\Database\factories\SavingProductFactory;

class SavingProduct extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'code',
        'minimum_balance',
        'interest',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
        'approved_by',
        'approved_user_remark',
        'rejected_by',
        'rejected_user_remark',
        'initial_deposit_amount'
    ];


    protected $table = 'saving_products';

    /**
     * Get the user that owns the SavingProduct
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user that owns the SavingProduct
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function updated_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /**
     * Get the user that owns the SavingProduct
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function deleted_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by', 'id');
    }

    /**
     * Get the user that owns the SavingProduct
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function approved_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }

    /**
     * Get the user that owns the SavingProduct
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function rejected_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by', 'id');
    }

    /**
     * Get all of the glAccounts for the SavingProduct
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function glAccounts(): HasMany
    {
        return $this->hasMany(SavingProductGlMapping::class, 'product_id', 'id');
    }
}
