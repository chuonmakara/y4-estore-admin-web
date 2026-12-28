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
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            // shipments
$table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
$table->string('tracking_number');
$table->string('shipping_provider');
$table->string('shipping_status', 20);
$table->dateTime('shipped_date')->nullable();
$table->dateTime('delivery_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
