<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Artikel extends Model
{
       protected $fillable = [
        'titel',
        'slug',
        'content',
        'category_id',
        'thumbnail',
    ];
     public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}