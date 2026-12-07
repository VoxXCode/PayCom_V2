<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('components', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('type', 30)->index();
            $table->string('name', 150);
            $table->unsignedBigInteger('base_price')->default(0);
            $table->string('socket', 30)->nullable();
            $table->unsignedSmallInteger('tdp')->default(0);
            $table->boolean('has_igpu')->default(false);
            $table->string('form_factor', 20)->nullable();
            $table->string('ram_type', 20)->nullable();
            $table->unsignedSmallInteger('capacity_gb')->nullable();
            $table->unsignedSmallInteger('speed_mhz')->nullable();
            $table->unsignedSmallInteger('wattage')->nullable();
            $table->string('supported_form_factors', 100)->nullable();
            $table->string('specs_summary', 255)->default('');
            $table->boolean('is_custom')->default(false);
            $table->string('image_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('components');
    }
};
