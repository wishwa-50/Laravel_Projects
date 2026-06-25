<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollectorHasLeadForOperations extends Model
{
    use HasFactory;

    protected $table = 'collector_has_lead_for_operations';

    protected $fillable = [
        'lead_id',
        'route_id',
        'collector_id',
        'created_by',
        'updated_by',
    ];

    public function customerLead()
    {
        return $this->belongsTo(CustomerLead::class, 'lead_id', 'id');
    }

    public function route()
    {
        return $this->belongsTo(Route::class, 'route_id', 'id_route');
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collector_id', 'id');
    }
}
