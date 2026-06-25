<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BusinessSubCategories extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['category_id', 'sub_category', 'created_by', 'updated_by', 'deleted_by'];
    protected $table = 'business_sub_categories';

    public function category()
    {
        return $this->belongsTo(BusinessCategories::class, 'category_id', 'id');
    }
}
