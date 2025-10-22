<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_name',
        'category_image',
    ];

    // Always include this accessor in JSON
    protected $appends = ['image_url'];

    /**
     * A category has many subcategories.
     */
    public function scategories()
    {
        return $this->hasMany(Scategorie::class, 'categorie_id', 'id');
    }

    /**
     * Accessor for image_url.
     */
    public function getImageUrlAttribute()
    {
        return $this->category_image
            ? asset('storage/' . $this->category_image)
            : asset('assets/placeholder-category.jpg');
    }
}