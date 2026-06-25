<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeasingGuarantor extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'leasing_guarantor';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'customer_leasing_id',
        'customer_id',
        'guarantor_index',
        'type',
    ];

    /**
     * Relationships
     */
    public function customerLeasing() // Renamed for clarity

    {
        // Updated foreign key 🛠️
        return $this->belongsTo(CustomerLeasing::class , 'customer_leasing_id');
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class , 'customer_id');
    }
}
