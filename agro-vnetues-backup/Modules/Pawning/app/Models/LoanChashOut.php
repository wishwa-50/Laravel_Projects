<?php

namespace Modules\Pawning\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Pawning\Database\factories\LoanChashOutFactory;

class LoanChashOut extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    protected static function newFactory(): LoanChashOutFactory
    {
        //return LoanChashOutFactory::new();
    }
}
