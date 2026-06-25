<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Leasings\Database\factories\LeasingOverPaymentFactory;

class LeasingOverPayment extends Model
{
    use UserActivityLogger, HasFactory;

    protected $fillable = [
        'facility_id',
        'amount',
        'receipt_no',
        'date',
    ];
    protected $table = 'leasing_over_payments';

    /**
     * Get the user that owns the GroupLoanOverPayment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(LeasingFacilityDetail::class, 'facility_id');
    }

}
