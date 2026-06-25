<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinanceAuditTrail extends Model
{
    use UserActivityLogger, HasFactory;

    protected $table = 'finance_audit_trails';

    protected $fillable = [
        'event',
        'model',
        'model_id',
        'old_values',
        'new_values',
        'user_id',
        'ip_address',
    ];
}
