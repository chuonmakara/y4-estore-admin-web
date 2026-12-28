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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            // orders
$table->string('order_number')->unique();
$table->foreignId('user_id')->constrained();
$table->dateTime('order_date');
$table->decimal('total_amount', 10, 2);
$table->string('payment_status', 30)->default('unpaid');
$table->string('order_status', 20)->default('pending');
$table->boolean('stock_deducted')->default(false);
$table->text('internal_note')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
