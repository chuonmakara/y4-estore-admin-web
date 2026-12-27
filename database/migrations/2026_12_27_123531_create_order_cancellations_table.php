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
        Schema::create('order_cancellations', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            // order_cancellations
$table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
$table->text('cancellation_reason');
$table->foreignId('approved_by')->nullable()->constrained('users');
$table->dateTime('cancellation_date');
$table->string('cancellation_status', 20);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_cancellations');
    }
};
