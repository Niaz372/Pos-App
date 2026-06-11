<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{public function up(): void
{
    Schema::table('products', function (Blueprint $table) {
        // প্রোডাক্টের বিক্রয়মূল্যের (price) ঠিক পরে purchase_price কলামটি তৈরি করা হলো
        $table->decimal('purchase_price', 10, 2)->nullable()->after('price')->comment('ক্রয়মূল্য');
    });
}

public function down(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn('purchase_price');
    });
}
};