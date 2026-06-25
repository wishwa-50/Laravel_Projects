<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserDetails extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'full_name',
        'nic',
        'contact_no',
        'dob',
        'address',
        'designation_id',
        'joining_date',
        'created_by',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function designation(){
        return $this->belongsTo(Designation::class, 'designation_id', 'id');
    }
}
