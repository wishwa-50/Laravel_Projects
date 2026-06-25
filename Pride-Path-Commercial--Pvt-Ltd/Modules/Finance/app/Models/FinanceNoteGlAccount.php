<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceNoteGlAccount extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    protected $table = 'finance_note_gl_accounts';

    protected $fillable = [
        'note_id',
        'category_id',
    ];


    public function note()
    {
        return $this->belongsTo(FinanceNote::class, 'note_id');
    }

    public function gl_account()
    {
        return $this->belongsTo(FinanceCategory::class, 'category_id');
    }
}
