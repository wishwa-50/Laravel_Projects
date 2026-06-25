<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Database\factories\FinanceCreitDebitNoteDetailFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinanceCreditDebitNoteDetail extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'branch_id',
        'credit_debit_note_id',
        'type',
        'gl_id',
        'amount',
        'remarks',
    ];

    protected static function newFactory(): FinanceCreitDebitNoteDetailFactory
    {
        //return FinanceCreitDebitNoteDetailFactory::new();
    }

    public function credit_debit_note_header()
    {
        return $this->belongsTo(FinanceCreditDebitNoteHeader::class, 'credit_debit_note_id');
    }

    public function gl_account()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}
