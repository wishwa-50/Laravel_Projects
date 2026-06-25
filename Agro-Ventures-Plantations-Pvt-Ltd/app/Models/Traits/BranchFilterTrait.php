<?php

namespace App\Models\Traits;

trait BranchFilterTrait
{
    public function scopeBranchFilter($query, $branchId)
    {
        if ($branchId) {
            return $query->whereHas('created_by', function ($query) use ($branchId) {
                $query->where('branch_id', $branchId);
            });
        }
        return $query;
    }
}

