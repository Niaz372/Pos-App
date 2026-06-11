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
    Schema::create('sales', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_no')->unique();
        $table->foreignId('customer_id')->constrained()->onDelete('cascade');
        
        // এই কলামগুলো আপনার মাইগ্রেশনে মিসিং ছিল
        $table->foreignId('product_id')->nullable()->constrained()->onDelete('cascade'); 
        $table->integer('quantity')->default(0);
        
        $table->decimal('total_amount', 12, 2)->default(0);
        $table->decimal('paid_amount', 12, 2)->default(0);
        $table->decimal('due_amount', 12, 2)->default(0);
        $table->string('payment_status')->default('paid');
        $table->date('sale_date')->nullable(); // এটি কন্ট্রোলারে ব্যবহার করেছেন তাই যোগ করুন
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
