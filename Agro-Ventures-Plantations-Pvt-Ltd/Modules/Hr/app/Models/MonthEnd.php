<?php

namespace Modules\Hr\app\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MonthEnd extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'year',
        'month',
        'company_id',
        'schedule_date',
        'run_date',
        'status',
        'created_by',
    ];

    public static function findOrCreateMonthEnd(array $data, string $date)
    {
        $monthEnd = self::where('month', $data['month'])
            ->where('year', $data['year'])
            ->where('company_id', $data['company_id'])
            ->first();

        if (!$monthEnd) {
            $monthEnd = self::create([
                'year' => $data['year'],
                'month' => $data['month'],
                'company_id' => $data['company_id'],
                'schedule_date' => Carbon::parse("{$data['year']}-{$data['month']}-{$date}"),
                'created_by' => auth()->id ?? null,
            ]);
        }

        return $monthEnd;
    }
}
