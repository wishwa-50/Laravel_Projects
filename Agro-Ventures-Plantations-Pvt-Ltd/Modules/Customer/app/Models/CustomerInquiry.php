<?php

namespace Modules\Customer\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User;
use Modules\Admin\app\Models\Branch;
use Modules\Customer\Database\factories\CustomerInquiryFactory;
use Modules\GroupLoan\app\Models\GroupLoanCenter;
use PhpOffice\PhpSpreadsheet\Chart\Title;

class CustomerInquiry extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'branch_id',
        'center_id',
        'titles_id',
        'full_name',
        'nic',
        'gender',
        'marital_status',
        'mobile_no',
        'image',
        'pdf_file',
        'residential_address',
        'status',
        'taken_customer',
        'inquiry_type',
        'is_customer',
        'facility_ststus',
        'inquiry_date',
        'request_facility_amount',
        'approved_facility_amount',
        'created_by',
        'approved_by',
        'approved_date',
        'rejected_by',
        'rejected_reason',
        'rejected_date',
    ];

    /**
     * Get the branch the CustomerInquiry
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }


    /**
     * Get the center the CustomerInquiry
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function center(): BelongsTo
    {
        return $this->belongsTo(GroupLoanCenter::class, 'center_id', 'id');
    }


    /**
     * Get the title of the CustomerInquiry
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function title(): BelongsTo
    {
        return $this->belongsTo(Title::class);
    }

    /**
     * Get the created_by the CustomerInquiry
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user that approved the CustomerInquiry
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function approved_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }
    /**
     * Get the user that rejected the CustomerInquiry
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function rejected_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by', 'id');
    }

    
}
