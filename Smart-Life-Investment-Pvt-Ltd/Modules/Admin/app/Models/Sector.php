<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\SectorFactory;

class Sector extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['main_sector_id', 'sub_sector_id', 'sector'];

    protected $table = 'sectors';

    public function category()
    {
        return $this->belongsTo(BusinessCategories::class, 'main_sector_id', 'id');
    }
    public function sub_sector()
    {
        return $this->belongsTo(BusinessSubCategories::class, 'sub_sector_id', 'id');
    }
}
