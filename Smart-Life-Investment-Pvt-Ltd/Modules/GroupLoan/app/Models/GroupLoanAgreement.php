<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\GroupLoan\Database\factories\GroupLoanAgreementFactory;

class GroupLoanAgreement extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    protected static function newFactory(): GroupLoanAgreementFactory
    {
        //return GroupLoanAgreementFactory::new();
    }
}
