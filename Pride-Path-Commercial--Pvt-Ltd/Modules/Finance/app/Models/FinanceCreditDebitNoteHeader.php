<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinanceCreitDebitNoteHeaderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinanceCreditDebitNoteHeader extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */

    protected $table = 'finance_credit_debit_note_header';

    protected $fillable = [
        'ref_no',
        'created_by',
        'created_date',
        'updated_by',
        'updated_date',
        'approve_status',
        'approved_by',
        'approved_date',
        'rejected_by',
        'rejected_date',
        'deleted_by',
    ];

    protected static function newFactory(): FinanceCreitDebitNoteHeaderFactory
    {
        //return FinanceCreitDebitNoteHeaderFactory::new();
    }

    public function credit_debit_note_detail()
    {
        return $this->hasMany(FinanceCreditDebitNoteDetail::class, 'credit_debit_note_id', 'id');
    }

    public function reference()
    {
        return $this->belongsTo(FinanceGlTransaction::class, 'ref_no', 'reference_no');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejected_user()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }
}
