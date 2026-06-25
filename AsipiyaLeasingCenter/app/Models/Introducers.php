<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Introducers extends Model
{
    /** @use HasFactory<\Database\Factories\IntroducersFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'introducer_type',        // Enum: 'Individual' or 'Agency' 🏢👤
        'name',                   // Name of Individual or Agency
        'registration_no',        // NIC for individuals / Business Reg for Agencies
        'contact_person',         // Specific contact name (useful for Agencies)
        'primary_contact',        // Main phone number
        'secondary_contact',      // Alternative mobile/landline
        'email',                  // For sending commission slips/statements
        'address',                // Physical address
        'commission_rate',        // % or Fixed amount per successful lease 💰
        'bank_details',           // JSON or string for easier payouts 🏦
        'remarks',                // Internal notes
        'status',                 // Active/Inactive toggle
        'created_by',             // Track which staff member onboarded them 
    ];
}