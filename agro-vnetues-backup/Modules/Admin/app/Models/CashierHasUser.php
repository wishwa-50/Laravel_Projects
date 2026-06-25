<?php

namespace Modules\Admin\app\Models;

use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\Database\factories\CashierHasUserFactory;

class CashierHasUser extends Model
{
    use HasFactory,UserActivityLogger;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'branch_id',
        'cashier_id',
        'user_id',
        'status',
    ];
    protected $table = 'cashier_has_users';

    /**
     * Get the user that owns the CashierHasUser
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function cashier(): BelongsTo
    {
        return $this->belongsTo(Cashier::class, 'cashier_id', 'id');
    }
    /**
     * Get the user that owns the CashierHasUser
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public static function getActiveCashier()
    {
        $cashier = self::where('user_id', auth()->user()->id)->where('status', 'active')->first()?->cashier;
        return $cashier;
    }
}
