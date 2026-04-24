<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $table = 'tbl_product_images';
    protected $guarded = [];
    public $timestamps = false; // Kyunke aapke table mein timestamps nahi hain
}
