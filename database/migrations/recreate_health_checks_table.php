<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('health_checks');

        Schema::create('health_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->date('tanggal');
            $table->decimal('tinggi', 5, 1);
            $table->decimal('berat', 5, 1);
            $table->decimal('imt', 4, 1);
            $table->string('kategori');
            $table->unsignedSmallInteger('sistolik')->nullable();
            $table->unsignedSmallInteger('diastolik')->nullable();
            $table->decimal('asam_urat', 4, 1)->nullable();
            $table->decimal('hemoglobin', 4, 1)->nullable();
            $table->unsignedSmallInteger('gula_darah')->nullable();
            $table->string('jenis_gula')->nullable();
            $table->string('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_checks');
    }
};