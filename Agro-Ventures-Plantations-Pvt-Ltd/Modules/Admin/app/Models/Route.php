<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\Database\factories\RouteFactory;

class Route extends Model
{
    use UserActivityLogger, HasFactory,SoftDeletes;

    protected $table = 'routes';


    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    public function start_city(){
        return $this->belongsTo(Cities::class, 'starting_city', 'id');
    }

    public function end_city(){
        return $this->belongsTo(Cities::class, 'ending_city', 'id');
    }

//    protected static function newFactory(): RouteFactory
//    {
//        //return RouteFactory::new();
//    }
}
