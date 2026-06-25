<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RouteHasOfficer extends Model
{
    protected $table = 'route_has_officers';

    protected $fillable = [
        'route_id',
        'officer_id',
        'started_at',
        'ended_at',
    ];

    public function route()
    {
        return $this->belongsTo(Route::class);
    }
}
