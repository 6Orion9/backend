<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scategorie extends Model
{
    use HasFactory;

    protected $fillable = [
        'subcategory_name',
        'subcategory_image',
        'categorie_id'
    ];

    protected $appends = ['image_url'];

    /**
     * A subcategory belongs to a category.
     */
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id', 'id');
    }

    /**
     * A subcategory has many articles.
     */
    public function articles()
    {
        return $this->hasMany(Article::class, 'scategorie_id', 'id');
    }

    /**
     * Accessor for image_url.
     */
    public function getImageUrlAttribute()
    {
        return $this->subcategory_image
            ? asset('storage/' . $this->subcategory_image)
            : null;
    }
}
