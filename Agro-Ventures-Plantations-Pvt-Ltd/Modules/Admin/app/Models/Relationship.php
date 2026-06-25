<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\RelationshipFactory;

class Relationship extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['relationship'];
    protected $table = 'relationships';

//    protected static function newFactory(): RelationshipFactory
//    {
        //return RelationshipFactory::new();
//    }
}
