<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceReasonCategory extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'name',
        'model',
        'reason_type',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
