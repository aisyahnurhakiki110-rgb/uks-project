   <?php

   use Illuminate\Database\Migrations\Migration;
   use Illuminate\Database\Schema\Blueprint;
   use Illuminate\Support\Facades\Schema;

   return new class extends Migration
   {
       public function up(): void
       {
           Schema::create('health_checks', function (Blueprint $table) {
               $table->id();
               $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
               $table->date('tanggal');
               $table->decimal('berat_badan', 5, 1);
               $table->decimal('tinggi_badan', 5, 1);
               $table->decimal('imt', 4, 1);
               $table->unsignedSmallInteger('sistolik')->nullable();
               $table->unsignedSmallInteger('diastolik')->nullable();
               $table->decimal('hemoglobin', 4, 1)->nullable();
               $table->decimal('asam_urat', 4, 1)->nullable();
               $table->string('kategori_imt');
               $table->string('kategori_tensi')->nullable();
               $table->string('kategori_hb')->nullable();
               $table->string('kategori_asam_urat')->nullable();
               $table->unsignedTinyInteger('level_akhir')->default(0);
               $table->string('status_akhir');
               $table->text('hasil_akhir');
               $table->string('catatan')->nullable();
               $table->timestamps();
           });
       }

       public function down(): void
       {
           Schema::dropIfExists('health_checks');
       }
   };