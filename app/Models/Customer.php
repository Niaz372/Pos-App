<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    // শুধুমাত্র এই ফিল্ডগুলোর নাম এখানে থাকবে
    protected $fillable = [
        'name',
        'email',
        'phone',
        'city',
        'address'
    ];
}