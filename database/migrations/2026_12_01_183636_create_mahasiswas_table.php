<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->string('nim', 20)->primary();
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('dosen_wali_nidn', 20)->nullable();
            $table->foreign('dosen_wali_nidn')
                ->references('nidn')
                ->on('dosens')
                ->nullOnDelete();
            $table->foreignId('kelas_id')
                ->nullable()
                ->constrained('kelas')
                ->nullOnDelete();
            $table->foreignId('kurikulum_id')
                ->nullable()
                ->constrained('kurikulums')
                ->nullOnDelete();
            $table->string('nama', 100);
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->text('alamat')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('program_studi', 100);
            $table->unsignedInteger('angkatan');
            $table->unsignedInteger('semester_aktif')->default(1);
            $table->unsignedInteger('jatah_sks')->default(24);
            $table->enum('status_akademik', ['Aktif', 'Cuti', 'Nonaktif', 'Lulus'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};
