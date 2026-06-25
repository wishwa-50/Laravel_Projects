<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Setting extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'company_id',
        'logo',
        'title',
        'description',
        'copyright',
        'contact_no',
        'currency',
        'symbol',
        'email',
        'address',
        'address_2',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
