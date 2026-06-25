<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LeadOccupation extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function lead()
    {
        return $this->belongsTo(CustomerLead::class, 'lead_id');
    }
}
