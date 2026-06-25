<?php

namespace Modules\Pawning\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Pawning\Database\factories\PawningChargesFactory;

class PawningCharges extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'loan_id',
        'chatge_type',
        'amount',
        'created_user_id',
        'remark',
    ];

    public function loans(): BelongsTo
    {
        return $this->belongsTo(PawningLoan::class, 'loan_id');
    }
}
