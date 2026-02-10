<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::table('mata_pelajaran', function (Blueprint $table) {

            $table->enum('tingkat', ['10', '11', '12', 'semua'])->nullable()->after('nama_mapel');
            $table->string('jurusan', 50)->nullable()->after('tingkat');
            $table->integer('jam_pelajaran')->default(2)->after('jurusan');
            $table->enum('jenis', ['wajib', 'peminatan', 'lintas_minat'])->default('wajib')->after('jam_pelajaran');

            if (Schema::hasColumn('mata_pelajaran', 'kelompok')) {
                $table->string('kelompok', 50)->nullable()->change();
            } else {
                $table->string('kelompok', 50)->nullable()->after('jenis');
            }
        });
    }

    public function down(): void
    {
        Schema::table('mata_pelajaran', function (Blueprint $table) {
            $table->dropColumn(['tingkat', 'jurusan', 'jam_pelajaran', 'jenis']);
        });
    }
};
