<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ArticleImage extends Model
{
    protected $fillable = [
        'article_id',
        'url',
        'caption',
        'sort_order',
        'is_main',
    ];

    // 👇 Add this so the accessor is always included in JSON
    protected $appends = ['url_full'];

    /**
     * Accessor: return the full public URL for the stored image
     */
    public function getUrlFullAttribute()
{
    return $this->url ? asset('storage/' . $this->url) : null;
}

    
    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
