<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Relationship extends Model
{
    use HasFactory;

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
