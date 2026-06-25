<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerLeadHasComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_lead_id',
        'uploaded_user',
        'text',
        'stage',
    ];

    public function customerLead()
    {
        return $this->belongsTo(CustomerLead::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_user');
    }
}
