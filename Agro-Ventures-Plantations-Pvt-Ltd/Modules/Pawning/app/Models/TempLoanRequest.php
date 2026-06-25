<?php

namespace Modules\Pawning\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Admin\app\Models\PawningCategory;
use Modules\Admin\app\Models\PawningKT;
use Modules\Admin\app\Models\PawningSubCategory;
use Modules\Admin\app\Models\PawningTypes;
use Modules\Customer\app\Models\Customer;
use Modules\Pawning\Database\factories\TempLoanRequestFactory;

class TempLoanRequest extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'nic',
        'product_id',
        'interest',
        'period',
        'type_id',
        'category_id',
        'sub_category_id',
        'model',
        'gross_Weight',
        'net_Weight',
        'qty',
        'actual_ct_of_gold',
        'densimeter_ct_of_gold',
        'max_value',
        'loan_amount',
        'remarks',
        'created_user_id',
    ];

    public function customers()
    {
        return $this->belongsTo(Customer::class,'customer_id');
    }
    public function products()
    {
        return $this->belongsTo(Product::class,'product_id');
    }
    public function categoryies()
    {
        return $this->belongsTo(PawningCategory::class,'category_id');
    }
    public function types()
    {
        return $this->belongsTo(PawningTypes::class,'type_id');
    }

    public function sub_categories()
    {
        return $this->belongsTo(PawningSubCategory::class,'sub_category_id');
    }
    public function actual_ct()
    {
        return $this->belongsTo(PawningKT::class,'actual_ct_of_gold');
    }
    public function densimeter_ct()
    {
        return $this->belongsTo(PawningKT::class,'densimeter_ct_of_gold');
    }
    /**
     * Get all of the comments for the TempLoanRequest
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function conditions(): HasMany
    {
        return $this->hasMany(TempLoanRequestHasConditions::class, 'temp_loan_request_id',);
    }
    public function product_period(): BelongsTo
    {
        return $this->belongsTo(ProductHasPeriod::class, 'period');
    }
}
