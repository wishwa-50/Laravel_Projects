<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\ArticleConditionFactory;

class ArticleCondition extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['code','name'];
    protected $table = 'article_conditions';

//    protected static function newFactory(): ArticleConditionFactory
//    {
//        //return ArticleConditionFactory::new();
//    }
}
