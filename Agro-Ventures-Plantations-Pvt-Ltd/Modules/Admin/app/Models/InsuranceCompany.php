<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\InsuranceCompanyFactory;

class InsuranceCompany extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['company_name'];
    protected $table = 'insurance_companies';

//    protected static function newFactory(): InsuranceCompanyFactory
//    {
//        //return InsuranceCompanyFactory::new();
//    }
}
