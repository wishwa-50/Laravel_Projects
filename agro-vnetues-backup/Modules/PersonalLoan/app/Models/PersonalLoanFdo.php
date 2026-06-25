<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalLoanFdo extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'route_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'fdo_id',
        'fdo_status',
        'active_date',
        'inactive_date',
    ];
    protected $table = 'personal_loan_fdos';

    /**
     * Get the user that owns the BusinessLoanFdo
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function route(): BelongsTo
    {
        return $this->belongsTo(PersonalLoanRoute::class, 'route_id', 'id');
    }

    public function fdo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'fdo_id', 'id');
    }
}
