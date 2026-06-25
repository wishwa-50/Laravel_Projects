<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\TitlesFactory;

class Titles extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['title','created_by','updated_by','deleted_by'];
    protected $table = 'titles';


//    protected static function newFactory(): TitlesFactory
//    {
//        //return TitlesFactory::new();
//    }
}
