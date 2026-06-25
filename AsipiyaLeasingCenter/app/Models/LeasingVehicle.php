<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeasingVehicle extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'leasing_vehicle';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'leasing_vehicle_id',
        'customer_leasing_id',
        'vehicle_type_id',
        'vehicle_make_id',
        'vehicle_model_id',
        'vehicle_status',
        'engine_cc',
        'chasis_no',
        'manufacturing_year',
        'color_id',
        'usage',
        'country_of_origin',
        'type_of_body',
        'equipment',
        'registered_year',
        'registered_no',
        'valutaion_company_id',
        'insuarancee_company_id',
        'insurance_amount',
        'insurance_premium',
        'insuarance_start_date',
        'insuarance_expiry_date',
        'supplier_id',
        'supplier_rno',
        'market_value',
        'forced_sale_value',
        'invoice_value',
    ];

    /**
     * Relationships
     */
    public function leasingLoan()
    {
        return $this->belongsTo(CustomerLeasing::class, 'customer_leasing_id');
    }

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class, 'vehicle_type_id');
    }

    public function vehicleMake()
    {
        return $this->belongsTo(VehicleMake::class, 'vehicle_make_id');
    }

    public function vehicleModel()
    {
        return $this->belongsTo(VehicleModel::class, 'vehicle_model_id');
    }

    public function valuationCompany()
    {
        return $this->belongsTo(ValuationCompany::class, 'valutaion_company_id');
    }

    public function insuranceCompany()
    {
        return $this->belongsTo(InsuranceCompany::class, 'insuarancee_company_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Suppliers::class, 'supplier_id');
    }

    public function images()
    {
        return $this->hasMany(LeasingVehicleHasDocumentImage::class, 'leasing_vehicle_id');
    }
}
