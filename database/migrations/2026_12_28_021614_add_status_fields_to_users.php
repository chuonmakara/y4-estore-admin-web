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
        Schema::table('users', function (Blueprint $table) {
        if (! Schema::hasColumn('users', 'account_status')) {
            $table->string('account_status', 20)->default('active');
        }
        if (! Schema::hasColumn('users', 'deactivation_reason')) {
            $table->string('deactivation_reason')->nullable();
        }
        if (! Schema::hasColumn('users', 'status_updated_at')) {
            $table->timestamp('status_updated_at')->nullable();
        }
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
