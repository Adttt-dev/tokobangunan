<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('status_changed_at')->nullable()->after('status');
            $table->timestamp('status_seen_at')->nullable()->after('status_changed_at');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('product_image')->nullable()->after('product_name');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', fn (Blueprint $table) => $table->dropColumn('product_image'));
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn(['status_changed_at', 'status_seen_at']));
    }
};
