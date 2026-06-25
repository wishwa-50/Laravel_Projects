<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceNote extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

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
