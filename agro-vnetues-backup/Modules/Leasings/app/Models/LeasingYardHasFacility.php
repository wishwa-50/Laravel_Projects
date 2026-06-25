<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\app\Models\VehicleYard;
use Modules\Leasings\Database\factories\LeasingYardHasFacilityFactory;

class LeasingYardHasFacility extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'yard_id',
        'check_list_id',
        'check_list_release_id',
        'release_status',
        'auction_company_id',
        'auction_address',
        'auction_location',
    ];

    protected $table = 'leasing_yard_has_facilities';

    public function facility_detail()
    {
        return $this->belongsTo(LeasingFacilityDetail::class, 'facility_id', 'id');
    }
    public function yard()
    {
        return $this->belongsTo(VehicleYard::class, 'yard_id', 'id');
    }
}
