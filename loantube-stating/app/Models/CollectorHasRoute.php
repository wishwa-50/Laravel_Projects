<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollectorHasRoute extends Model
{
    use HasFactory;

    protected $table = 'collector_has_route';

    public $timestamps = false;

    protected $fillable = [
        'route_id',
        'collector_id',
        'branch_id',
    ];

    public function route()
    {
        return $this->belongsTo(Route::class, 'route_id');
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collector_id', 'id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}
