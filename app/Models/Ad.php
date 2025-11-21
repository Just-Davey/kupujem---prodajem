<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'condition',
        'image',
        'phone',
        'location',
        'user_id',
        'category_id',
    ];

    // Oglas pripada korisniku
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Oglas pripada kategoriji
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
    return $this->hasMany(AdImage::class);
    }
}