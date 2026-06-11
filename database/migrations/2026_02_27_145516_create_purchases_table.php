<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
      public function up(): void
    {
    Schema::create('purchases', function (Blueprint $table) {
        $table->id();
        $table->string('purchase_no')->unique(); 
        $table->foreignId('product_id')->constrained()->onDelete('cascade'); // এটি অবশ্যই যোগ করতে হবে
        $table->foreignId('supplier_id')->constrained()->onDelete('cascade');
        $table->date('purchase_date');
        $table->decimal('purchase_price', 12, 2); // এটি যোগ করুন
        $table->decimal('total_amount', 12, 2);
        $table->decimal('paid_amount', 12, 2)->default(0);
        $table->decimal('due_amount', 12, 2)->default(0);
        $table->integer('quantity')->default(0);
        $table->string('status')->default('received');
        $table->timestamps();
    });
   }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
