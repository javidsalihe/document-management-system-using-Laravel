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
        Schema::create('car_financials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained();
            $table->decimal('purchase_price', 12, 2);
            $table->date('purchase_date');
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->date('sale_date')->nullable();
            $table->date('payment_to_seller_date')->nullable();
            $table->date('payment_from_buyer_date')->nullable();
            $table->decimal('total_cost', 12, 2)->default(0);
            $table->decimal('profit', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_financials');
    }
};
