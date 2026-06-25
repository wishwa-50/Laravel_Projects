<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceCreditDebitNoteDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'credit_debit_note_id',
        'type',
        'gl_id',
        'amount',
        'remarks',
    ];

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
