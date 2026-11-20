<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'unit')) {
                $table->string('unit', 40)->default('pcs');
            }
            if (! Schema::hasColumn('products', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
        if (! Schema::hasTable('store_profiles')) {
            Schema::create('store_profiles', function (Blueprint $table) {
                $table->id();
                $table->string('name')->default('Usaha Bersama 2');
                $table->string('tagline')->nullable();
                $table->text('description')->nullable();
                $table->text('address')->nullable();
                $table->string('opening_hours')->nullable();
                $table->string('logo')->nullable();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('galleries')) {
            Schema::create('galleries', function (Blueprint $table) {
                $table->id();
                $table->string('image');
                $table->string('caption')->nullable();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('store_contacts')) {
            Schema::create('store_contacts', function (Blueprint $table) {
                $table->id();
                $table->string('whatsapp')->nullable();
                $table->string('phone')->nullable();
                $table->string('email')->nullable();
                $table->text('address')->nullable();
                $table->text('maps_url')->nullable();
                $table->string('instagram')->nullable();
                $table->string('facebook')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('store_contacts');
        Schema::dropIfExists('store_profiles');
    }
};
