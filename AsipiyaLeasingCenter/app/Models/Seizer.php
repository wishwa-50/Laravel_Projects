<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Seizer extends Model
{
    /** @use HasFactory<\Database\Factories\SeizerFactory> */
    use HasFactory, SoftDeletes; // 🗑️ Added SoftDeletes for memory-safe recovery tracking

    protected $fillable = [
        'seizer_type',    // Enum: Company or Personal 🏢👤
        'company_name',            // NIC*
        'company_registration',    // Seizer Name*
        'company_contact_no',      // Mobile No.*
        'NIC',   // Land Line No.*
        'seizer_contact_no',        // Address*
        'mobile_no',        // Remarks*
        'address',      // Status toggle
        'remarks',
        'status',     // Tracking who added the agent 🔑
    ];
}