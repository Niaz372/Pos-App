<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('sale_items', function (Blueprint $table) {
        // 🎯 সঠিকভাবে $table ভ্যারিয়েবলের ভেতর কলামটি তৈরি করা হলো
        $table->decimal('buy_price', 10, 2)->nullable()->after('product_id')->comment('বিক্রয়কালীন ক্রয়মূল্য');
    });
}

public function down(): void
{
    Schema::table('sale_items', function (Blueprint $table) {
        $table->dropColumn('buy_price');
    });
}

};