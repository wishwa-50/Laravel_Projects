<?php

namespace Modules\BusinessLoan\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\BusinessLoan\Database\factories\BusinessLoanWriteOffApprovalFactory;

class BusinessLoanWriteOffApproval extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'approved_user_id',
        'ip',
        'date_time',
        'approved_status',
        'comment'
    ];

}
