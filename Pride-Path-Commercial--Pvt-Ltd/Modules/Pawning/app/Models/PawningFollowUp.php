<?php

namespace Modules\Pawning\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Pawning\Database\factories\PawningFollowUpFactory;

class PawningFollowUp extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'loan_id',
        'date',
        'remark',
        'user_id',
        'next_follow_up_date'
    ];

    protected $table = 'loan_follow_ups';
    

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function loan(): BelongsTo
    {
        return $this->belongsTo(PawningLoan::class, 'loan_id');
    }
}
