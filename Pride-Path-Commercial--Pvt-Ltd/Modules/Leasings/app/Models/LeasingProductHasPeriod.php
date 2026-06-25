<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Leasings\Database\factories\LeasingProductHasPeriodFactory;

class LeasingProductHasPeriod extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_id',
        'period_id',
        'facility_no',
        'lower_range',
        'upper_range',
        'interest_rate',
        'od_rate',
        'od_rate2',
    ];

    protected $table = 'leasing_product_has_periods';

    public function period_data(): BelongsTo
    {
        return $this->belongsTo(LoanPeriods::class, 'period_id');
    }
}
