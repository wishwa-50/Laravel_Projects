<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceOtherCharge extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    protected $table = 'finance_other_charges';

    protected $fillable = [
        'name',
        'model',
        'type',
        'amount',
        'gl_id',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
