<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerLeadAgreementSigning extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_lead_id',
        'agreement_signing_date',
        'photos',
        'location',
        'comment',
        'agreement_signing_address',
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
