<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceTermsOfPayment extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    protected $table = 'finance_terms_of_payments';

    protected $fillable = [
        'name',
        'description',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
