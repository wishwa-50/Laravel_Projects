<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerLeadSecondVisit extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_lead_id',
        'second_visit_location',
        'second_visit_latitude',
        'second_visit_longitude',
        'photos',
        'comment',
        'approve_amount',
        'customer_stock_value',
        'second_visit_visitted_date',
        'second_visit_visited_date',
        'second_visit_aprroval_status',
        'selfy_of_the_second_visit_location',
        'location_mismatch_status'
    ];

    protected $casts = [
        'photos' => 'array',
    ];

    public function customerLead()
    {
        return $this->belongsTo(CustomerLead::class);
    }
}
