<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('jadwal_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('kelas_id')->constrained()->onDelete('cascade');
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('topik');
            $table->text('deskripsi');
            $table->string('metode_mengajar');
            $table->text('media_pembelajaran')->nullable();
            $table->text('evaluasi')->nullable();
            $table->string('file_attachment')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'tanggal']);
            $table->index(['kelas_id', 'tanggal']);
            $table->index(['jadwal_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatans');
    }
};
