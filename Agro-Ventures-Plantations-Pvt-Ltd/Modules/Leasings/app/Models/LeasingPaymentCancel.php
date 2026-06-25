<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingPaymentCancelFactory;

class LeasingPaymentCancel extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'receipt_no_id',
        'receipt_amount',
        'status',
        'request_user_remark',
        'request_user_id',
        'request_ip',
        'approved_user_remark',
        'approved_user_id',
        'approved_ip',
    ];

    protected $table = 'leasing_payment_cancels';

    public function facility()
    {
        return $this->belongsTo(LeasingFacilityDetail::class, 'facility_id');
    }


    public function payment()
    {
        return $this->belongsTo(LeasingPayment::class, 'receipt_no_id');
    }

    public function request_user()
    {
        return $this->belongsTo(User::class, 'request_user_id');
    }
}
