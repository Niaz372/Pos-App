<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    // আপনার fillable প্রপার্টিগুলো নিচে অলরেডি থাকতে পারে, তা অপরিবর্তিত রাখুন
    protected $guarded = []; 

    // 🎯 এই মেথডটি মিসিং থাকার কারণে রিলেশন এরর আসছিল
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    // প্রোডাক্টের সাথে রিলেশন
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}