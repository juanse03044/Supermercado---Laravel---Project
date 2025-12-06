<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $fillable = ['name', 'image'];

    public function category()
{
    return $this->belongsTo(Category::class);
}

public function products()
{
    return $this->hasMany(Products::class, 'category_id');
}

}
