<?php

namespace Modules\Pawning\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\app\Models\ArticleCondition;
use Modules\Pawning\Database\factories\TempLoanRequestHasConditionsFactory;

class TempLoanRequestHasConditions extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'temp_loan_request_id',
        'condition_id',
    ];
    /**
     * Get the user that owns the TempLoanRequestHasConditions
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function condition(): BelongsTo
    {
        return $this->belongsTo(ArticleCondition::class, 'condition_id');
    }
}
