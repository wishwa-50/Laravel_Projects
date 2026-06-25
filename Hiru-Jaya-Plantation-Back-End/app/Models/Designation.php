<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Designation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['designation','code','created_by','updated_by','deleted_by'];
    protected $table = 'designations';

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
