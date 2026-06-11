<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    // ডাটাবেসে এই কলামগুলো সেভ করার পারমিশন দেওয়া হলো
    protected $fillable = [
        'shop_name',
        'shop_email',
        'shop_phone',
        'shop_address',
        'shop_logo',
        'currency_symbol',
    ];
}