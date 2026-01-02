<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
    $table->id();
    $table->foreignId('supplier_id')->constrained()->onDelete('cascade'); 
    $table->integer('order_month');
    $table->integer('order_year'); 
    $table->enum('status', ['Pending', 'Ordered', 'Received'])->default('Pending');
    $table->timestamps();
    $table->unique(['supplier_id', 'order_month', 'order_year']);
});

    }
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
