<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'code', 
        'category_id', 
        'brand_id', 
        'price', 
        'quantity', // এই লাইনটি অবশ্যই থাকতে হবে
        'description',
        'image',
        'manufacture_date',
        'expiry_date'
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function brand() {
        return $this->belongsTo(Brand::class);
    }
}