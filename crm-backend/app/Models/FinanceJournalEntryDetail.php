<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceJournalEntryDetail extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */

    protected $table = 'finance_journal_entries_details';

    protected $fillable = [
        'journal_entry_id',
        'branch_id',
        'gl_id',
        'credit_amount',
        'debit_amount',
        'remarks',
    ];

    public function journal_entry_header()
    {
        return $this->belongsTo(FinanceJournalEntryHeader::class, 'journal_entry_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function gl_account()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id');
    }
}
