<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('sale_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sale_id')->constrained()->onDelete('cascade'); // মূল সেলস টেবিলের সাথে কানেক্টেড
        $table->foreignId('product_id')->constrained()->onDelete('cascade'); // প্রোডাক্ট বা ওষুধের আইডি
        $table->integer('qty'); // ওষুধের পরিমাণ
        $table->decimal('unit_price', 10, 2); // প্রতি পিসের দাম
        $table->timestamps();
    });
}
};
