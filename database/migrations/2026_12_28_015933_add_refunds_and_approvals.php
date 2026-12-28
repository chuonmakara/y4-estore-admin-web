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
        //
        if (! Schema::hasTable('payment_approvals')) {
        Schema::create('payment_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users');
            $table->string('approval_status', 20);
            $table->dateTime('approval_date');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    Schema::table('payments', function (Blueprint $table) {
        $table->decimal('refunded_amount', 10, 2)->default(0);
        $table->dateTime('refunded_at')->nullable();
        $table->text('refund_reason')->nullable();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
