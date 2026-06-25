<?php

namespace Modules\BusinessLoan\app\Models; use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanProductHasSavingsController;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanProductHasSavingsRequest;
use Modules\BusinessLoan\Database\factories\BusinessLoanProductFactory;

class BusinessLoanProduct extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_name',
        'created_by',
        'updated_by',
        'deleted_by',
        'status',
    ];
    protected $table = 'business_loan_products';

    public function periods(): HasMany
    {
        return $this->hasMany(BusinessLoanProductHasPeriod::class, 'product_id', 'id');
    }

    public function charges()
    {
        return $this->hasMany(BusinessLoanProductHasCharges::class, 'product_id');
    }
    public function savings(): HasMany
    {
        return $this->hasMany(BusinessLoanProductHasSaving::class, 'product_id', 'id');
    }

    public function glAccounts(): HasMany
    {
        return $this->hasMany(BusinessLoanProductGlMapping::class, 'product_id', 'id');
    }
}
