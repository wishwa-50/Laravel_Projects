<?php

namespace Modules\Pawning\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Pawning\Database\factories\ProductHasPeriodFactory;

class ProductHasPeriod extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_id',
        'period_id',
        'advance_amount',
        'interest_rate',
        'over_due_rate',
    ];

    protected static function newFactory()
    {
        //return ProductHasPeriodFactory::new();
    }
    /**
     * Get the user that owns the ProductHasPeriod
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function period_name(): BelongsTo
    {
        return $this->belongsTo(LoanPeriods::class, 'period_id');
    }
}
