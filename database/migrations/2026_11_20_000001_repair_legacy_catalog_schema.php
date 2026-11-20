<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $categoryColumns = [
            'name' => ! Schema::hasColumn('categories', 'name'),
            'slug' => ! Schema::hasColumn('categories', 'slug'),
            'description' => ! Schema::hasColumn('categories', 'description'),
            'is_active' => ! Schema::hasColumn('categories', 'is_active'),
        ];

        if (in_array(true, $categoryColumns, true)) {
            Schema::table('categories', function (Blueprint $table) use ($categoryColumns) {
                if ($categoryColumns['name']) {
                    $table->string('name')->nullable();
                }
                if ($categoryColumns['slug']) {
                    $table->string('slug')->nullable();
                }
                if ($categoryColumns['description']) {
                    $table->text('description')->nullable();
                }
                if ($categoryColumns['is_active']) {
                    $table->boolean('is_active')->default(true);
                }
            });
        }

        if (! Schema::hasColumn('products', 'stock')) {
            Schema::table('products', function (Blueprint $table) {
                $table->integer('stock')->default(0);
            });
        }
    }

    public function down(): void
    {
        // Perbaikan skema database lama tidak dibalik agar data tetap aman.
    }
};
