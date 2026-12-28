<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (! Schema::hasColumn('products', 'sku')) {
                    $table->string('sku')->nullable()->unique();
                }
                if (! Schema::hasColumn('products', 'price')) {
                    $table->decimal('price', 10, 2)->nullable();
                }
                if (! Schema::hasColumn('products', 'stock')) {
                    $table->unsignedInteger('stock')->default(0);
                }
            });

            return;
        }

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sku')->unique();
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'stock')) {
            Schema::table('products', function (Blueprint $table) {
                $cols = array_filter(['sku', 'price', 'stock'], fn ($c) => Schema::hasColumn('products', $c));
                if ($cols) {
                    $table->dropColumn($cols);
                }
            });

            return;
        }

        Schema::dropIfExists('products');
    }
};
