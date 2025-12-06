<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'product_name',
        'product_price',
        'product_image',
        'category_id'
    ];

    public function products()
{
    return $this->hasMany(Products::class, 'category_id');
}

public function category()
{
    return $this->belongsTo(Category::class, 'category_id');
}


}
