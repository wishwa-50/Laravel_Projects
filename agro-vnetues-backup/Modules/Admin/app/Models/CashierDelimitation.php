<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\CashierDelimitationFactory;

class CashierDelimitation extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'cash_collection_id',
        'count',
        'type',
        'value',
        'cash_blance',
    ];
    protected $table = 'cashier_delimitations';
    protected static function newFactory()
    {
        //return CashierDelimitationFactory::new();
    }
}
