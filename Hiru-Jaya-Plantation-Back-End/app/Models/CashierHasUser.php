<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class CashierHasUser extends Model
{
    use HasFactory;
    protected $fillable = [
        'branch_id',
        'cashier_id',
        'user_id',
        'status',
    ];
    protected $table = 'cashier_has_users';

    public function cashier()
    {
        return $this->belongsTo(Cashier::class, 'cashier_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public static function getActiveCashier()
    {
        $cashier = self::where('user_id', auth()->user()->id)->where('status', 'active')->first()?->cashier;
        return $cashier;
    }
}
