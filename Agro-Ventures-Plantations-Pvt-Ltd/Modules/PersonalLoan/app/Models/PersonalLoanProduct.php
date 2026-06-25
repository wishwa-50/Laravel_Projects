<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\PersonalLoan\Database\factories\PersonalLoanProductFactory;

class PersonalLoanProduct extends Model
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
    protected $table = 'personal_loan_products';

    public function periods(): HasMany
    {
        return $this->hasMany(PersonalLoanProductHasPeriod::class, 'product_id', 'id');
    }

    public function charges()
    {
        return $this->hasMany(PersonalLoanProductHasCharges::class, 'product_id');
    }
//    public function savings(): HasMany
//    {
//        return $this->hasMany(PersonalLoanProductHasSaving::class, 'product_id', 'id');
//    }
}
