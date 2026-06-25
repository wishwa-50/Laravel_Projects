<?php

namespace Modules\GroupLoan\app\Models;

use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\GroupLoan\Database\factories\GroupLoanProductFactory;

class GroupLoanProduct extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_name',
        'cycle_no',
        'created_by',
        'updated_by',
        'deleted_by',
        'status',
    ];
    protected $table = 'group_loan_products';

    /**
     * Get all of the comments for the GroupLoanProduct
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function periods(): HasMany
    {
        return $this->hasMany(GroupLoanProductHasPeriod::class, 'product_id', 'id');
    }

    public function charges(): HasMany
    {
        return $this->hasMany(GroupLoanProductHasCharge::class, 'product_id', 'id');
    }

    public function savings(): HasMany
    {
        return $this->hasMany(GroupLoanProductHasSaving::class, 'product_id', 'id');
    }

    public function glAccounts(): HasMany
    {
        return $this->hasMany(GroupLoanProductGlMapping::class, 'product_id', 'id');
    }

    public function latest_saving()
    {
        return $this->hasOne(GroupLoanProductHasSaving::class, 'product_id', 'id')->latest();
    }
}
