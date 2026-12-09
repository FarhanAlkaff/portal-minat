<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            // Link ke PORMIN (Pendaftaran)
            $table->foreignId('student_registration_id')->nullable()->unique()->constrained()->nullOnDelete();

            // Akademik PORSIS
            $table->foreignId('academic_year_id')->constrained()->restrictOnDelete();
            $table->foreignId('grade_id')->constrained()->restrictOnDelete();
            $table->foreignId('campus_id')->constrained()->restrictOnDelete();
            $table->string('student_number', 30)->nullable()->unique(); // NIS (Nomor Induk Siswa PORSIS)
            $table->string('status', 30)->default('Aktif'); // Aktif, Lulus, Mutasi, Mengundurkan Diri
            $table->string('data_completion_status', 30)->default('Belum Lengkap'); // Belum Lengkap, Lengkap
            $table->string('photo')->nullable(); // Path foto profile

            // Biodata Siswa (Foto 2)
            $table->string('nik', 30)->nullable();
            $table->string('nisn', 30)->nullable();
            $table->string('full_name');
            $table->string('nickname')->nullable();
            $table->string('birth_place');
            $table->date('birth_date');
            $table->enum('gender', ['L', 'P']);
            $table->string('religion', 30)->default('Islam');
            $table->string('email')->nullable();
            $table->text('address');
            $table->unsignedSmallInteger('child_order')->default(1);
            $table->string('kk_number', 30)->nullable();
            $table->unsignedSmallInteger('siblings_count')->default(0);
            $table->string('grandfather_name')->nullable();
            $table->string('transport_mode', 50)->nullable();
            $table->string('aspiration', 100)->nullable(); // Cita-cita

            // Kolom Kanan Biodata Siswa
            $table->string('citizenship', 30)->default('WNI');
            $table->string('rt_rw', 30)->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('birth_cert_no', 120)->nullable(); // Nomor Akta Kelahiran
            $table->string('previous_school')->nullable();
            $table->string('ijazah_no', 100)->nullable();
            $table->string('kks_no', 100)->nullable();
            $table->unsignedSmallInteger('weight')->nullable(); // Berat Badan (kg)
            $table->unsignedSmallInteger('height')->nullable(); // Tinggi Badan (cm)
            $table->unsignedSmallInteger('distance_to_school')->nullable(); // Jarak ke Sekolah (km)
            $table->string('residence_type', 60)->default('Bersama Orang Tua'); // Tempat Tinggal Anak

            // Biodata Ayah
            $table->string('father_nik', 30)->nullable();
            $table->string('father_name');
            $table->date('father_birth_date')->nullable();
            $table->string('father_phone', 50)->nullable();
            $table->string('father_income', 60)->nullable();
            $table->string('father_job', 100)->nullable();
            $table->string('father_education', 40)->nullable();

            // Biodata Ibu
            $table->string('mother_nik', 30)->nullable();
            $table->string('mother_name');
            $table->date('mother_birth_date')->nullable();
            $table->string('mother_phone', 50)->nullable();
            $table->string('mother_income', 60)->nullable();
            $table->string('mother_job', 100)->nullable();
            $table->string('mother_education', 40)->nullable();

            // Biodata Wali Murid (Opsional)
            $table->string('guardian_relation', 50)->nullable();
            $table->string('guardian_nik', 30)->nullable();
            $table->string('guardian_name')->nullable();
            $table->date('guardian_birth_date')->nullable();
            $table->string('guardian_phone', 50)->nullable();
            $table->string('guardian_income', 60)->nullable();
            $table->string('guardian_job', 100)->nullable();
            $table->string('guardian_education', 40)->nullable();

            $table->timestamps();

            $table->index(['academic_year_id', 'grade_id', 'campus_id']);
            $table->index('status');
            $table->index('data_completion_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
