<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\Database\factories\CompulsorySavingIntrestFactory;

class CompulsorySavingIntrest extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
     protected $fillable = [
        'rate',
        'main_product_id',
        'created_user',
        'start_date',
        'end_date',
    ];
    protected $table = 'compulsory_saving_intrests';
    /**
     * Get the user that owns the CompulsorySavingIntrest
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function created_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_user', 'id');
    }
    /**
     * Get the user that owns the CompulsorySavingIntrest
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(MainProducts::class, 'main_product_id', 'id');
    }
}
