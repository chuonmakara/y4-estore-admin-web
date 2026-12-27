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
        Schema::create('order_confirmations', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            // order_confirmations
$table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
$table->foreignId('admin_id')->nullable()->constrained('users');
$table->string('confirmation_status', 20);
$table->dateTime('confirmation_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_confirmations');
    }
};
