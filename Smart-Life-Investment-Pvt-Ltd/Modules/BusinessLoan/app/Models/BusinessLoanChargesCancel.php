<?php

namespace Modules\BusinessLoan\app\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\BusinessLoan\Database\factories\BusinessLoanChargesCancelFactory;

class BusinessLoanChargesCancel extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'charges_id',
        'status',
        'request_user',
        'request_user_remark',
        'approved_user',
        'approved_user_remark',
        'request_date',
        'approved_date',
        'reject_user_remark',
        'reject_user',
    ];
    protected $table = 'business_loan_charges_cancels';
    public function facility()
    {
        return $this->belongsTo(BusinessLoanFacilityDetails::class, 'facility_id');
    }
    /**
     * Get the user that owns the FacilityCancel
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function request_user()
    {
        return $this->belongsTo(User::class, 'request_user');
    }
    public function approved_user_name()
    {
        return $this->belongsTo(User::class, 'approved_user');
    }
    public function reject_user_name()
    {
        return $this->belongsTo(User::class, 'reject_user');
    }
    /**
     * Get the user that owns the BusinessLoanChargesCancel
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function charges()
    {
        return $this->belongsTo(BusinessLoanFacilityCharge::class, 'charges_id');
    }
    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updated_by()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_user');
    }
    public function reject_user()
    {
        return $this->belongsTo(User::class, 'reject_user');
    }
    public function request_user_name()
    {
        return $this->belongsTo(User::class, 'request_user');
    }

}
