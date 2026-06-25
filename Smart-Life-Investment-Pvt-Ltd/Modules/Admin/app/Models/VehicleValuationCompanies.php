<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleValuationCompanies extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'br_no',
        'company_name',
        'contact_person',
        'address',
        'mobile_no',
        'landline_no',
        'remark',
    ];

    protected $table = 'vehicle_valuation_companies';

//    protected static function newFactory(): VehicleValuationCompaniesFactory
//    {
//        //return VehicleValuationCompaniesFactory::new();
//    }
}
