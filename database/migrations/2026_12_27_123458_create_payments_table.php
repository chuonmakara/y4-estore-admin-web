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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            // payments
$table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
$table->string('payment_method', 20);
$table->string('transaction_reference')->nullable();
$table->string('payment_proof')->nullable();
$table->string('verification_status', 20)->nullable();
$table->decimal('collected_amount', 10, 2)->nullable();
$table->dateTime('collected_at')->nullable();
$table->foreignId('collected_by')->nullable()->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
