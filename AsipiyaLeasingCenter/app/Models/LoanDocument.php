<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanDocument extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'path',
        'customer_loan_id',
    ];

    public function loan()
    {
        return $this->belongsTo(CustomerLoan::class, 'customer_loan_id', 'id');
    }

    public function getUrlAttribute()
    {
        if (!$this->path) {
            return null;
        }
        // Check if path implies external URL or storage
        if (filter_var($this->path, FILTER_VALIDATE_URL)) {
            return $this->path;
        }

        // Dynamically determining disk could be better, but user asked for cloud specifically now.
        // We defer to default handling or explicit s3 check.
        // If the file exists on s3, return s3 url.
        try {
            if (\Illuminate\Support\Facades\Storage::disk('s3')->exists($this->path)) {
                return \Illuminate\Support\Facades\Storage::disk('s3')->url($this->path);
            }
        } catch (\Throwable $e) {
            // S3 driver missing or not configured, fallback to public
        }

        // Fallback to public if not on s3 (backward compatibility)
        return \Illuminate\Support\Facades\Storage::disk('public')->url($this->path);
    }

    // Append 'url' to JSON array
    protected $appends = ['url'];
}
