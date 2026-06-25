<?php

namespace Modules\Admin\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'name',
        'code',
        'company_id',
        'status',
    ] ;

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
    
}
