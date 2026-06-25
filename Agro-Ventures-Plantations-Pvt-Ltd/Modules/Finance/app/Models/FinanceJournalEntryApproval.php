<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinanceJournalEntryApprovalFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceJournalEntryApproval extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'journal_entry_id',
        'user_id',
        'datetime',
        'approved_status',
        'comment',
        'ip',
        'approval',
    ];

    public function journal_entry_header()
    {
        return $this->belongsTo(FinanceJournalEntryHeader::class, 'journal_entry_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
