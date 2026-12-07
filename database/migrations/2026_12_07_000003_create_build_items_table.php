<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('build_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('build_id')->constrained('pc_builds')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('component_id')->constrained('components')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('category', 30);
            $table->unsignedInteger('custom_price')->nullable();
            $table->timestamps();

            $table->unique(['build_id', 'category'], 'uq_build_category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('build_items');
    }
};
