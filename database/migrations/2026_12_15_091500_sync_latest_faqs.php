<?php

use App\Models\Faq;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $items = [
            [
                'old_question' => 'Apakah satu orang tua bisa mendaftarkan lebih dari satu anak?',
                'category' => 'Pendaftaran',
                'question' => 'Apakah satu orang tua bisa mendaftarkan lebih dari satu anak atau di kampus berbeda?',
                'answer' => 'Ya, orang tua dapat mendaftarkan beberapa anak sekaligus melalui menu "Daftar Sekarang". Selain itu, satu anak juga diperbolehkan mendaftar di lebih dari satu kampus yang berbeda (misalnya Kampus Sudirman KM 3 dan Kampus Sukarela KM 7), namun tidak dapat mendaftar dua kali di kampus yang sama.',
                'sort_order' => 1,
            ],
            [
                'old_question' => 'Bagaimana jika saya lupa atau kehilangan nomor pendaftaran?',
                'category' => 'Pendaftaran',
                'question' => 'Bagaimana jika saya lupa atau kehilangan nomor pendaftaran?',
                'answer' => 'Orang tua cukup membuka menu "Cek Pendaftaran", lalu masukkan Nama Lengkap/Panggilan Calon Murid atau Nomor HP yang didaftarkan beserta Tanggal Lahir ananda. Sistem akan langsung menampilkan data pendaftaran Anda.',
                'sort_order' => 2,
            ],
            [
                'old_question' => null,
                'category' => 'Pendaftaran',
                'question' => 'Bagaimana cara daftar bagi alumni atau murid aktif Al-Azhar Cairo (Jalur Alumni)?',
                'answer' => 'Khusus murid aktif/alumni TK atau SD Al-Azhar Cairo yang ingin melanjutkan jenjang (misalnya TK-B ke SD atau SD ke SMP), orang tua tidak perlu mengisi formulir dari nol. Cukup buka menu "Daftar Jalur Alumni" di halaman pendaftaran, masukkan NIS PORSIS dan Tanggal Lahir ananda, lalu pilih Tahun Ajaran, Grade, dan Kampus tujuan. Data akan ditarik otomatis dan langsung berstatus Layak Observasi.',
                'sort_order' => 3,
            ],
            [
                'old_question' => 'Bagaimana jika usia calon murid belum mencapai batas minimal jenjang?',
                'category' => 'Aturan Usia',
                'question' => 'Bagaimana jika usia calon murid belum mencapai batas minimal jenjang?',
                'answer' => 'Untuk pendaftaran online baru, sistem memvalidasi usia calon murid secara otomatis per 1 Juli sesuai ketentuan masing-masing jenjang. Jika usia ananda belum mencukupi untuk tahun ajaran yang dipilih, pendaftaran akan ditahan dan sistem langsung memberikan rekomendasi Tahun Ajaran berikutnya yang sesuai dengan usia ananda.',
                'sort_order' => 4,
            ],
            [
                'old_question' => null,
                'category' => 'Pembayaran',
                'question' => 'Bagaimana alur pembayaran pendaftaran dan daftar ulang?',
                'answer' => 'Pembayaran terdiri dari 2 tahap: (1) Uang Pendaftaran sebesar Rp 300.000 dibayarkan secara tunai (Cash) langsung ke panitia/kasir sekolah sebelum jadwal observasi; (2) Uang Daftar Ulang dibayarkan melalui Transfer Bank ke rekening sekolah/yayasan setelah ananda mengikuti observasi dan dinyatakan Diterima.',
                'sort_order' => 5,
            ],
            [
                'old_question' => 'Apa saja berkas fisik yang perlu dibawa saat jadwal observasi?',
                'category' => 'Observasi & Syarat',
                'question' => 'Apa saja berkas fisik yang perlu dibawa saat jadwal observasi?',
                'answer' => 'Dokumen yang perlu dibawa saat hadir observasi antara lain: Bukti Pendaftaran Resmi (PDF) yang sudah dicetak, Surat Panggilan Observasi, fotokopi Akta Kelahiran (2 lembar, tunjukkan asli), fotokopi Kartu Keluarga (2 lembar), fotokopi KTP Ayah & Ibu (2 lembar), pasfoto berwarna 3x4 (5 lembar), serta fotokopi rapor/ijazah legalisir sesuai ketentuan jenjang di halaman Persyaratan.',
                'sort_order' => 6,
            ],
            [
                'old_question' => 'Bagaimana cara mengetahui pengumuman kelulusan observasi?',
                'category' => 'Observasi & Hasil',
                'question' => 'Bagaimana cara mengetahui pengumuman kelulusan dan mengunduh SK Hasil Observasi?',
                'answer' => 'Hasil observasi diinformasikan melalui WhatsApp resmi panitia dan dapat dicek kapan saja melalui menu "Cek Pendaftaran" (dengan verifikasi tanggal lahir). Setelah hasil diunggah panitia, orang tua dapat langsung mengunduh SK Hasil Observasi dari halaman status pendaftaran.',
                'sort_order' => 7,
            ],
            [
                'old_question' => null,
                'category' => 'PORSIS & Daftar Ulang',
                'question' => 'Apa yang harus dilakukan setelah calon murid dinyatakan Diterima?',
                'answer' => 'Setelah status menjadi Diterima, orang tua menyelesaikan pembayaran Daftar Ulang via Transfer Bank ke rekening sekolah, lalu menekan tombol "Lengkapi Biodata PORSIS" di halaman hasil pendaftaran untuk melengkapi data induk siswa (biodata ayah, ibu, dan pas foto wajib diisi).',
                'sort_order' => 8,
            ],
        ];

        foreach ($items as $item) {
            $existing = null;
            if (!empty($item['old_question'])) {
                $existing = Faq::where('question', $item['old_question'])->first();
            }
            if (!$existing) {
                $existing = Faq::where('question', $item['question'])->first();
            }

            if ($existing) {
                $existing->update([
                    'category' => $item['category'],
                    'question' => $item['question'],
                    'answer' => $item['answer'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                ]);
            } else {
                Faq::create([
                    'category' => $item['category'],
                    'question' => $item['question'],
                    'answer' => $item['answer'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                ]);
            }
        }
    }

    public function down(): void
    {
        // Keep FAQs intact on rollback
    }
};
