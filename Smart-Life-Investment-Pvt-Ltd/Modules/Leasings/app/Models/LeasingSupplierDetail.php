<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\app\Models\Designation;
use Modules\Admin\app\Models\Occupation;

class LeasingSupplierDetail extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'registration_no',
        'address',
        'occupation_id',
        'income',
        'cheque_name',
        'created_by',
        'updated_by',
    ];

    public function created_by_user()
    {
        return $this->belongsTo(User::class,'created_by',);
    }
    public function occupation()
    {
        return $this->belongsTo(Occupation::class,'occupation_id');
    }

//    protected static function newFactory(): LeasingSupplierDetailFactory
//    {
//        //return LeasingSupplierDetailFactory::new();
//    }
}
