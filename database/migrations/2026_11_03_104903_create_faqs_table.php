<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->string('category')->default('Umum'); // Umum, Pendaftaran, Observasi, Biaya, dll
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed initial FAQs from existing settings or comprehensive defaults
        $now = now();
        $initialFaqs = [
            [
                'question' => 'Apakah satu orang tua bisa mendaftarkan lebih dari satu anak?',
                'answer' => 'Ya, orang tua dapat mendaftarkan beberapa anak sekaligus. Cukup lakukan pendaftaran baru untuk masing-masing anak melalui menu "Daftar Sekarang", lalu simpan masing-masing nomor pendaftaran yang diperoleh.',
                'category' => 'Pendaftaran',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Bagaimana jika saya lupa atau kehilangan nomor pendaftaran?',
                'answer' => 'Orang tua tidak perlu panik. Anda cukup membuka menu "Cek Pendaftaran", lalu masukkan Nama Lengkap/Panggilan Calon Murid serta Tanggal Lahir ananda. Sistem akan langsung menemukan data bukti pendaftaran Anda.',
                'category' => 'Pendaftaran',
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Apa saja berkas fisik yang perlu dibawa saat jadwal observasi?',
                'answer' => 'Dokumen yang perlu dibawa antara lain: Bukti Pendaftaran Resmi (PDF) yang sudah dicetak, Surat Panggilan Observasi, fotokopi Akta Kelahiran, fotokopi Kartu Keluarga (KK), fotokopi KTP kedua orang tua, serta pasfoto calon murid.',
                'category' => 'Observasi & Syarat',
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Bagaimana jika usia calon murid belum mencapai batas minimal jenjang?',
                'answer' => 'Sistem akan menandai calon murid dengan status "Belum Cukup Umur". Berkas dan kesiapan ananda akan dinilai lebih lanjut melalui tahapan observasi dan evaluasi kesiapan psikologis oleh tim pendidik sekolah.',
                'category' => 'Aturan Usia',
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Bagaimana cara mengetahui pengumuman kelulusan observasi?',
                'answer' => 'Hasil observasi akan diberitahukan melalui WhatsApp resmi panitia dan status perkembangan dapat dicek setiap saat secara berkala melalui menu "Cek Pendaftaran" pada website PORMIN ini.',
                'category' => 'Observasi & Hasil',
                'sort_order' => 5,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('faqs')->insert($initialFaqs);
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
