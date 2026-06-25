<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CostomizedSkipDate extends Model
{
    protected $fillable = [
        'due_skip_id',
        'skip_date',
        'reason',
    ];

    public function dueSkip()
    {
        return $this->belongsTo(DueSkip::class);
    }
}
