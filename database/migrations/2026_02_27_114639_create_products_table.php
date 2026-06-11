<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('code')->nullable();
        $table->foreignId('category_id')->constrained()->onDelete('cascade');
        $table->foreignId('brand_id')->nullable()->constrained()->onDelete('cascade');
        $table->decimal('price', 12, 2);
        
        // এখানে সরাসরি কলাম যোগ করুন, after() ব্যবহার করবেন না
        $table->date('manufacture_date')->nullable(); 
        $table->date('expiry_date')->nullable();
        
        $table->integer('quantity')->default(0);
        $table->text('description')->nullable();
        $table->string('image')->nullable();
        $table->timestamps();
    });
}

    public function down()
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn(['manufacture_date', 'expiry_date']);
    });
}
};