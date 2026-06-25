<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\CashCollectionFactory;

class CashCollection extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'cash_register_id',
        'micro_collections',
        'bl_collections',
        'pl_collections',
        'hp_collections',
        'pawning_collections',
        'total_collection',
        'total_cash_in_hand',
        'excess_cash',
    ];
    protected $table = 'cash_collections';

    protected static function newFactory()
    {
        //return CashCollectionFactory::new();
    }
}
