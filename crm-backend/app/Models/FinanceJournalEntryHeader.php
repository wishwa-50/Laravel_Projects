<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceJournalEntryHeader extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'finance_journal_entries_header';

    protected $fillable = [
        'ref_no',
        'description',
        'created_by',
        'created_date',
        'updated_by',
        'updated_date',
        'approve_status',
        'first_approved_by',
        'first_approved_date',
        'approved_by',
        'approved_date',
        'rejected_by',
        'rejected_date',
        'is_reversed',
        'deleted_by',
    ];

    public function journal_entry_detail()
    {
        return $this->hasMany(FinanceJournalEntryDetail::class, 'journal_entry_id', 'id');
    }

    public function created_user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updated_user()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleted_user()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function reference()
    {
        return $this->belongsTo(FinanceGlTransaction::class, 'ref_no', 'reference_no');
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

    public function journal_entry_approval()
    {
        return $this->hasMany(FinanceJournalEntryApproval::class, 'journal_entry_id', 'id');
    }

    public function journal_entry_reverse()
    {
        return $this->hasOne(FinanceJournalEntryReverse::class, 'journal_entry_id', 'id');
    }
}
