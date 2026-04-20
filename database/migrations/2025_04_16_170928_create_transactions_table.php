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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('to_user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('from_country_id')->nullable()->constrained('countries');
            $table->foreignId('from_city_id')->nullable()->constrained('cities');
            $table->foreignId('to_country_id')->nullable()->constrained('countries');
            $table->foreignId('to_city_id')->nullable()->constrained('cities');
            $table->foreignId('sent_currency_id')->constrained('currencies');
            $table->decimal('sent_amount', 20, 4);
            $table->foreignId('received_currency_id')->constrained('currencies');
            $table->decimal('received_amount', 20, 4);
            $table->decimal('exchange_rate', 15, 6)->nullable();
            $table->foreignId('exchange_rate_id')->nullable()->constrained('exchange_rates');
            $table->decimal('converted_amount', 20, 4)->nullable();
            $table->decimal('remaining_amount', 20, 4)->nullable();
            $table->foreignId('transaction_type_id')->nullable()->constrained('transaction_types');
            $table->foreignId('money_status_id')->nullable()->constrained('money_status');
            $table->foreignId('payment_category_id')->nullable()->constrained('payment_categories');
            $table->foreignId('branch_id')->nullable()->constrained('branches');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
