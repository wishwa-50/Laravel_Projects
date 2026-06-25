<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinanceJournalEntryReverseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceJournalEntryReverse extends Model
{
    use UserActivityLogger, HasFactory, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'journal_entry_id',
        'reversed_by',
        'reversed_at',
        'reversed_status',
        'comment',
        'ip',
        'ref_no',
        'first_approve_status',
        'first_approved_by',
        'first_approved_at',
        'approve_status',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
    ];

    public function journal_entry_header()
    {
        return $this->belongsTo(FinanceJournalEntryHeader::class, 'journal_entry_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'reversed_by');
    }

    public function first_approved_user()
    {
        return $this->belongsTo(User::class, 'first_approved_by');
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
