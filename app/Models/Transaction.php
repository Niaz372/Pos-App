<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
   public function customer() {
    return $this->belongsTo(Customer::class);
}

public function supplier() {
    return $this->belongsTo(Supplier::class);
}

public function paymentMethod() {
    return $this->belongsTo(PaymentMethod::class);
}
}
