<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('name');
        });

        Schema::table('brands', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('name');
            $table->string('logo')->nullable()->after('slug');
        });

        $this->populateSlugs('categories', 'category');
        $this->populateSlugs('brands', 'brand');

        Schema::table('categories', function (Blueprint $table) {
            $table->string('slug')->change();
            $table->unique('slug');
        });

        Schema::table('brands', function (Blueprint $table) {
            $table->string('slug')->change();
            $table->unique('slug');
        });

        Schema::create('brand_category', function (Blueprint $table) {
            $table->foreignId('brand_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->primary(['brand_id', 'category_id']);
        });

        $existingProductPairs = DB::table('products')
            ->whereNotNull('category_id')
            ->whereNotNull('brand_id')
            ->select('brand_id', 'category_id')
            ->distinct()
            ->get();

        foreach ($existingProductPairs as $pair) {
            DB::table('brand_category')->insertOrIgnore([
                'brand_id' => $pair->brand_id,
                'category_id' => $pair->category_id,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('brand_category');

        Schema::table('brands', function (Blueprint $table) {
            $table->dropUnique('brands_slug_unique');
            $table->dropColumn(['slug', 'logo']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique('categories_slug_unique');
            $table->dropColumn('slug');
        });
    }

    private function populateSlugs(string $table, string $fallback): void
    {
        $used = [];

        foreach (DB::table($table)->orderBy('id')->get(['id', 'name']) as $row) {
            $base = Str::slug($row->name) ?: $fallback.'-'.$row->id;
            $slug = $base;
            $suffix = 2;

            while (isset($used[$slug])) {
                $slug = $base.'-'.$suffix;
                $suffix++;
            }

            $used[$slug] = true;

            DB::table($table)
                ->where('id', $row->id)
                ->update(['slug' => $slug]);
        }
    }
};
