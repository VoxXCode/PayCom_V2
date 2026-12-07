<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pc_builds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->string('build_name', 120);
            $table->string('builder_name', 80);
            $table->string('purpose', 40)->default('Gaming')->index();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('total_price')->default(0);
            $table->unsignedInteger('total_wattage')->default(0);
            $table->unsignedInteger('recommended_psu')->default(0);
            $table->string('compatibility_status', 60)->default('Konfigurasi Belum Lengkap');
            $table->string('image_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pc_builds');
    }
};
