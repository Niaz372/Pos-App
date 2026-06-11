<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_no',
        'customer_id',
        'subtotal',
        'discount',
        'discount_type',
        'total_amount',
        'paid_amount',
        'due_amount',
        'payment_status',
        'payment_method',
        'sale_date'
    ];

    // 🎯 এই রিলেশনটি আপনার ফাইলে মিসিং ছিল, এটি যুক্ত করা হলো
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    // 🎯 ইনভয়েস আইটেমের রিলেশন (যা আপনার অলরেডি আছে)
    public function items()
    {
        return $this->hasMany(SaleItem::class, 'sale_id');
    }

    // 🎯 প্রতি ইনভয়েসের মোট কেনা দাম হিসাব করার কাস্টম মেথড (যা আপনার অলরেডি আছে)
    public function getTotalBuyingPriceAttribute()
    {
        return $this->items->sum(function($item) {
            return $item->qty * ($item->buy_price ?? 0);
        });
    }
}