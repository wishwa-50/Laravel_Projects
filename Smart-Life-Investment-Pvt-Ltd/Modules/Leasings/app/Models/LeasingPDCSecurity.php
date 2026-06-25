<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\app\Models\Bank;
use Modules\Customer\app\Models\Customer;

class LeasingPDCSecurity extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'facility_code_id',
        'type',
        'cheque_no',
        'cheque_date',
        'book_date',
        'bank_id',
        'cheque_status',
        'ownership',
        'reference_details',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
    protected $table = 'leasing_p_d_c_securities';

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id',);
    }

    public function facility()
    {
        return $this->belongsTo(LeasingLoanCode::class, 'facility_code_id',);
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id',);
    }
}
