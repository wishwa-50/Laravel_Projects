<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Database\factories\FinanceCustomerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinanceCustomer extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'type',
        'address',
        'gl_id',
        'branch_id',
        'contact_no',
        'e_mail',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function gl_account()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}
