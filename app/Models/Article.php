<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name',
        'brand',
        'model_code',
        'stock_quantity',
        'price',
        'main_image',
        'scategorie_id',
        'description',
    ];

    protected $casts = [
        'stock_quantity' => 'integer',
        'price' => 'decimal:2',
    ];

    /**
     * Always include this accessor in JSON responses
     */
    protected $appends = ['main_image_url'];

    /**
     * Accessor for full image URL
     * Builds a public URL for the stored image
     */
    public function getMainImageUrlAttribute()
    {
        return $this->main_image
            ? asset('storage/' . $this->main_image)
            : null;
    }

    /**
     * Relationships
     */
    public function scategorie()
    {
        return $this->belongsTo(Scategorie::class, 'scategorie_id', 'id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'article_id', 'id');
    }
    // app/Models/Article.php
public function images()
{
    return $this->hasMany(ArticleImage::class);
}
}