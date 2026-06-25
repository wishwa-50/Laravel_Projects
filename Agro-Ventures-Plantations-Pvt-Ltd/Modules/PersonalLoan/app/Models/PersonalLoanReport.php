<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\PersonalLoan\Database\factories\PersonalLoanReportFactory;

class PersonalLoanReport extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    protected static function newFactory(): PersonalLoanReportFactory
    {
        //return PersonalLoanReportFactory::new();
    }
}
