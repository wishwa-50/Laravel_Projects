<?php

namespace App\Models;

use Database\factories\FinanceCreitDebitNoteHeaderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class FinanceCreditDebitNoteHeader extends Model
{
    use HasFactory, SoftDeletes;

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
