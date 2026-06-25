<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceJournalEntryApproval extends Model
{
    use HasFactory, SoftDeletes;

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
