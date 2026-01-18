<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndexedArticle extends Model
{
    protected $fillable = [
        'article_id',
        'title',
        'body',
        'status',
        'last_event',
        'last_event_at',
    ];
}
