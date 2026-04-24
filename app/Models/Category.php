<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'tbl_categories';
    protected $guarded = [];

    // Ek category mein bohot saare products ho sakte hain
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
