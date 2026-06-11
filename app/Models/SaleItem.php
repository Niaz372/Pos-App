<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    use HasFactory;

    // 🎯 কলামগুলো সুনির্দিষ্ট করে দেওয়া হলো (quantity এবং price বাদ দেওয়া হয়েছে)
    protected $fillable = [
        'sale_id', 
        'product_id', 
        'qty', 
        'unit_price'
    ];

    // Sale মডেলের সাথে রিলেশন
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    // Product মডেলের সাথে রিলেশন
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}