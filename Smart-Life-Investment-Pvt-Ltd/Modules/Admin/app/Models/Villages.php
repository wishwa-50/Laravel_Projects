<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\Database\factories\VillagesFactory;

class Villages extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes;

    protected $table = 'villages';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'province_id',
        'district_id',
        'city_id',
        'branch_id',
        'village_name',
        'village_code',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id', 'id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'id');
    }

    public function city()
    {
        return $this->belongsTo(Cities::class, 'city_id', 'id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }
}
