<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    protected $table = 'tbl_products'; // Table ka sahi naam
    protected $guarded = []; // Taake data save ho sake

    // Ek product ki bohot saari images ho sakti hain
    // app/Models/Product.php
    public function category()
    {
        // Yahan foreign key check karein (category_id)
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }

    // Sirf main image uthane ke liye
    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class, 'product_id')->where('is_primary', 1);
    }

    public function reviews()
    {
        // Yahan 'product_id' aapki tbl_reviews ki foreign key hai
        return $this->hasMany(\App\Models\Review::class, 'product_id');
    }
}
