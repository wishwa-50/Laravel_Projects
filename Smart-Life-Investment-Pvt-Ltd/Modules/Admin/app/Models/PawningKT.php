<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\PawningKTFactory;

class PawningKT extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'pawning_type_id',
        'code',
        'name',
    ];
    protected $table = 'pawning_k_ts';

    public function pawning_type()
    {
        return $this->belongsTo(PawningTypes::class,'pawning_type_id', 'id');
    }
//    protected static function newFactory(): PawningKTFactory
//    {
//        //return PawningKTFactory::new();
//    }
}
