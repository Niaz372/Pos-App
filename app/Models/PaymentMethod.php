<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    // ডাটাবেসে যে কলামগুলোতে আমরা ডাটা সেভ করব
    protected $fillable = ['name', 'account_number', 'status'];
}