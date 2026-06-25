<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RouteHasCityForCityApi extends Model
{
    use HasFactory;

    protected $table = 'route_has_city_for_city_API';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'text',
        'root_name',
        'root_code',
        'root_id',
        'API_id',
    ];
}
