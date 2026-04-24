<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    // Aapki table ka naam
    protected $table = 'tbl_reviews';

    // Fillable columns jo hum form se save karenge
    protected $fillable = [
        'product_id',
        'user_id',
        'rating',
        'title',
        'comment',
        'is_approved'
    ];

    /**
     * Relationship: Ek review kisi ek User ka hota hai
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relationship: Ek review kisi ek Product par hota hai
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

}
