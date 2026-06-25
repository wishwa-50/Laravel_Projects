<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\app\Models\InsuranceCompany;
use Modules\Admin\app\Models\VehicleMake;
use Modules\Admin\app\Models\VehicleModel;
use Modules\Admin\app\Models\VehicleType;
use Modules\Admin\app\Models\VehicleValuationCompanies;
use Modules\Customer\app\Models\Customer;
use Modules\Leasings\Database\factories\LeasingVehicleDetailFactory;

class LeasingVehicleDetail extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_code_id',
        'customer_id',
        'type_id',
        'vehicle_status',
        'engine_cc',
        'chassis_no',
        'model_id',
        'make_id',
        'country_of_origin',
        'manufacturing_year',
        'color',
        'usage',
        'origin',
        'body_type',
        'equipment',
        'registered_year',
        'registered_no',
        'valuation_company_id',
        'insurance_company_id',
        'insurance_amount',
        'insurance_premium',
        'starting_date',
        'expiry_date',
        'supplier_id',
        'photo1',
        'photo2',
        'photo3',
        'photo4',
        'photo5',
        'photo6',
        'valuation_report',
        'cr_copy',
        'created_by',
        'engine_no',
        'photo9',
        'photo10',
        'deletion_copy',
        'revenue_license',
        'supp_inv',
    ];

    protected $table = 'leasing_vehicle_details';

    public function valuation_company()
    {
        return $this->hasOne(VehicleValuationCompanies::class,'id','valuation_company_id',);
    }
    public function insurance_company()
    {
        return $this->hasOne(InsuranceCompany::class,'id','insurance_company_id',);
    }
    public function created_by_user()
    {
        return $this->belongsTo(User::class,'created_by',);
    }

    public function supplier()
    {
        return $this->hasOne(LeasingSupplierDetail::class,'id','supplier_id',);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class,'customer_id',);
    }

    public function facility()
    {
        return $this->belongsTo(LeasingLoanCode::class,'facility_code_id','id');
    }

    public function vehicle_model()
    {
        return $this->hasOne(VehicleModel::class,'id');
    }

    public function vehicle_make()
    {
        return $this->hasOne(VehicleMake::class,'id','make_id');
    }
    public function vehicle_type()
    {
        return $this->hasOne(VehicleType::class,'id','type_id');
    }
}
