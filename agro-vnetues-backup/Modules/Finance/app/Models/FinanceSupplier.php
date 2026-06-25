<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Database\factories\FinanceSupplierFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceSupplier extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'pv_nic_no',
        'address',
        'type',
        'gl_id',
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

    public function grns()
    {
        return $this->hasMany(FinanceGoodsReceivedNoteHeader::class, 'supplier_id');
    }
}
