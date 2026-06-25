<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingPDCSecurityHasChequeFactory;

class LeasingPDCSecurityHasCheque extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    protected static function newFactory(): LeasingPDCSecurityHasChequeFactory
    {
        //return LeasingPDCSecurityHasChequeFactory::new();
    }
}
