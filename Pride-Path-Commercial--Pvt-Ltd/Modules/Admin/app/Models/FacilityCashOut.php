<?php

namespace Modules\Admin\app\Models;

use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\FacilityCashOutFactory;

class FacilityCashOut extends Model
{
    use  UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'cash_register_id',
        'cashier_id',
        'module',
        'facility_id',
        'amount',
        'date',
        'status',
        'description',
        'created_by',
        'approved_by',

    ];

    protected $table = 'facility_cash_outs';

    public function cashier(){
        return $this->belongsTo(CashierHasUser::class,'cashier_id');
    }

    public function cashRegister(){
        return $this->belongsTo(CashRegister::class,'cash_register_id');
    }
}
