<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceNote extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'finance_notes';

    protected $fillable = [
        'name',
        'note_no',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function note_gls()
    {
        return $this->hasMany(FinanceNoteGlAccount::class, 'note_id');
    }
}
