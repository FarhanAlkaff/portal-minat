# Tinjauan, Pemeriksaan Kualitas, & Panduan Alur Aplikasi PORMIN

Dokumen ini berisi hasil tinjauan menyeluruh, pemeriksaan kualitas sistem, analisis keamanan dan performa, serta panduan alur penggunaan untuk setiap peran pengguna pada aplikasi **PORMIN (Portal Minat) & PORSIS (Portal Siswa) Al-Azhar Cairo Palembang** sebelum dipasang ke server produksi.

---

## 1. Ringkasan Kondisi Aplikasi Saat Ini

- **Status Umum:** **Siap digunakan dengan catatan pembaruan skrip pengujian lama.** Seluruh fitur utama (Pendaftaran Baru, Jalur Alumni, Validasi Usia, Pencegahan Data Ganda per Kampus, Observasi, Unggah Scan SK, Pembayaran 2 Tahap, PORSIS, serta Impor/Ekspor Excel `.xlsx`) sudah terpasang dan berjalan dengan baik.
- **Teknologi yang Digunakan:**
  - Sisi Server (*Backend*): **PHP `^8.3`** (teruji pada PHP `8.3.33`) + **Laravel `^13.17`**
  - Pembuatan PDF & Kode QR: `barryvdh/laravel-dompdf` (`^3.1`) + `simplesoftwareio/simple-qrcode` (`^4.2`)
  - Pengolahan Excel: `phpoffice/phpspreadsheet` (`^5.12`)
  - Tampilan (*Frontend*): Blade + Bootstrap 5 + JavaScript ringan (tidak membutuhkan proses `npm run dev` terus-menerus di server produksi).
- **Kesesuaian untuk Laptop Tahun 2018:**
  - Jika aplikasi sudah dipasang di server/hosting, laptop keluaran **2018** sangat kompatibel dan ringan saat membukanya lewat peramban (*browser*), karena seluruh proses berat (PHP, basis data MySQL, pembuatan PDF, dan ekspor Excel) dikerjakan oleh server, bukan oleh laptop.

---

## 2. Alur Penggunaan Berdasarkan Masing-Masing Peran Pengguna

### A. Orang Tua / Wali — Pendaftar Murid Baru (Umum)
1. **Membuka Portal & Informasi:** Membuka halaman utama (`/`), membaca halaman Persyaratan (`/persyaratan`), Alur Pendaftaran (`/alur-pendaftaran`), Jadwal (`/jadwal`), atau Tanya Jawab (`/faq`).
2. **Mengisi Formulir Pendaftaran (`/pendaftaran`):**
   - Memilih Tahun Ajaran, Jenjang (PG/TK-A/TK-B/SD/SMP), Kampus, dan Kategori Siswa.
   - Sistem otomatis memeriksa **syarat usia** per 1 Juli (jika belum cukup umur, formulir memberikan peringatan dan saran Tahun Ajaran yang tepat, serta menolak pendaftaran daring baru yang belum memenuhi syarat usia).
   - Mengisi **No. Telp / HP** (boleh diawali `08`, `8`, atau `+628`, sebanyak 8–15 angka; sistem otomatis menyimpan tanpa angka `0` di depan karena kode negara `62` sudah ditambahkan otomatis oleh sistem WhatsApp).
   - Memeriksa ringkasan konfirmasi lalu mengirim formulir → mendapatkan **Nomor Pendaftaran** dan dapat langsung mengunduh **Bukti Pendaftaran (PDF)**.
3. **Pembayaran Tahap 1 (Sebelum Observasi):**
   - Orang tua membayar uang pendaftaran secara **tunai (*cash*) Rp 300.000** langsung ke panitia atau kasir sekolah.
4. **Cek Status, Surat Observasi, & SK Hasil (`/pendaftaran/cek`):**
   - Memverifikasi identitas dengan **Nomor Pendaftaran / Nama / No. HP + Tanggal Lahir Anak**.
   - Jika panitia sudah menjadwalkan observasi → tombol **Surat Observasi (PDF)** muncul.
   - Setelah admin mengunggah hasil pindai (*scan*) SK → tombol **Unduh SK Hasil Observasi** muncul.
5. **Jika Dinyatakan Diterima:**
   - Orang tua menyelesaikan **Pembayaran Tahap 2 (Daftar Ulang)** melalui **Transfer Bank** ke rekening sekolah/yayasan.
   - Melengkapi biodata lanjutan siswa di **PORSIS** melalui tombol **Lengkapi Biodata PORSIS** (wajib melengkapi data ayah, ibu, dan pas foto).

---

### B. Orang Tua / Wali — Jalur Alumni (Lanjut Jenjang TK → SD / SD → SMP)
1. Di halaman `/pendaftaran`, klik tombol **Daftar Jalur Alumni** (`/pendaftaran/alumni`).
2. **Langkah 1 (Verifikasi Data):** Masukkan **NIS PORSIS** dan **Tanggal Lahir Anak**.
3. **Langkah 2 (Pemilihan Tujuan):** Sistem menarik otomatis biodata anak dan orang tua dari basis data PORSIS. Orang tua cukup memilih **Tahun Ajaran**, **Jenjang Tujuan**, dan **Kampus Tujuan**.
4. Setelah dikirim, pendaftar langsung berstatus **`Layak Observasi`** (`Lolos Administrasi`) tanpa perlu menunggu pemeriksaan berkas dari awal, dan siap dijadwalkan observasi oleh panitia.

---

### C. Admin Jenjang (Panitia PG-TK / SD / SMP)
*Hak akses otomatis dibatasi hanya untuk jenjang yang ditugaskan kepada akun admin tersebut.*
1. **Beranda Admin (`/admin/dashboard`):** Memantau ringkasan jumlah pendaftar per jenjang, kampus, dan capaian target.
2. **Data Pendaftaran (`/admin/registrations`):**
   - Mencari, menyaring data, **Ekspor Excel (`.xlsx`)**, menginput pendaftar luring (**Input Baru**), atau mengubah biodata aman melalui tombol **Edit (jendela pop-up)** tanpa mengubah nomor pendaftaran, tanggal lahir, jenjang, kampus, atau status seleksi.
3. **Proses Seleksi 3 Langkah (`/admin/registrations/{id}`):**
   - **Tab 1 (Validasi Berkas):** Menetapkan `Lolos Administrasi` dan `Layak Observasi`.
   - **Tab 2 (Jadwal & WA):** Mengisi tanggal, jam, lokasi, ruang observasi → mengirim atau menyesuaikan pesan undangan WhatsApp ke orang tua.
   - **Tab 3 (Hasil & Keputusan):** Mengisi hasil observasi (`Lulus` / `Tidak Lulus`), keputusan penerimaan (`Diterima` / `Ditolak`), serta **mengunggah file pindai/PDF SK Hasil Observasi** (maksimal 5 MB, disimpan di penyimpanan privat server).
   - Jika status diubah menjadi **`Diterima`**, data siswa otomatis masuk ke **PORSIS**.
4. **Pencatatan Pembayaran 2 Tahap (`/admin/registrations/{id}` & `/admin/payments`):**
   - **Tahap 1 (Tunai Rp 300.000):** Klik cepat **Lunas Cash** di halaman Rekap Pembayaran atau di kartu Tahap 1 pada Detail Pendaftar.
   - **Tahap 2 (Daftar Ulang Transfer Bank):** Setelah mengecek mutasi rekening masuk, buka Detail Pendaftar → kartu **Tahap 2** (nominal dan rekening tujuan terisi otomatis sesuai pengaturan Jenjang/Kampus, dan tetap bisa disesuaikan) → klik **Tandai Lunas Daftar Ulang**.
   - Mengunduh laporan keuangan gabungan lewat tombol **Ekspor Excel (`.xlsx`)**.
5. **Data Siswa PORSIS (`/admin/porsis/students`):** Melihat, mengubah, mencetak biodata siswa, mengekspor Excel, dan memproses **Lanjut Jenjang Atas**.

---

### D. Admin Utama / Yayasan / Bendahara Pusat
Memiliki seluruh hak akses Admin Jenjang untuk semua jenjang, ditambah:
1. **Pengaturan Rekening & Nominal Daftar Ulang** di menu **Rekap Pembayaran** (mengatur nama bank, nomor rekening, atas nama, dan nominal acuan per Jenjang/Kampus).
2. **Impor Massal CSV Pendaftar** (`/admin/registrations/import`) serta **Impor & Templat Excel PORSIS**.
3. **Data Induk (*Master Data*):** Tahun Ajaran, Jenjang & Aturan Usia + Format NIS, Kampus, Kategori Siswa, serta **Pengaturan Website** (Tampilan Depan, Persyaratan, Tanya Jawab, Pengumuman, Pengaturan WhatsApp Fonnte/Tautan, serta Nama/TTD/Stempel Kepala Sekolah).
4. **Manajemen Akun Admin** (`/admin/users`) untuk membuat akun admin jenjang dan mengatur pembagian jenjangnya.

---

## 3. Hasil Pemeriksaan Kualitas & Pengujian Otomatis

Pengujian dijalankan pada **8 Desember 2026** menggunakan perintah `php artisan test`:

| Kelompok Pengujian | Status | Keterangan |
| --- | --- | --- |
| Fitur Baru: Ubah Data Aman (`RegistrationSafeEditTest`) | **Lulus (3/3)** | Jendela ubah data aman, perlindungan kolom sistem, sinkronisasi PORSIS, akses per jenjang |
| Fitur Baru: Validasi No. HP E.164 (`RegistrationPhoneE164Test`) | **Lulus (3/3)** | Masukan `08`/`+628` diterima (8–15 angka), tersimpan tanpa `0` di basis data |
| Fitur Baru: Pembayaran 2 Tahap & Rekap (`CashPaymentRecapTest`) | **Lulus (3/3)** | Tunai 300rb, Transfer Daftar Ulang, pengaturan per jenjang/kampus, Ekspor `.xlsx` |
| Fitur Baru: SK Hasil & Jalur Alumni (`ObservationResultAndAlumniTest`) | **Lulus (2/2)** | Unggah/unduh privat file pindai SK, verifikasi sesi orang tua, Jalur Alumni |
| Sistem Cadangan Otomatis (`BackupCommandTest`) | **Lulus (1/1)** | Perintah `php artisan pormin:backup` mencadangkan basis data & folder unggahan ke ZIP |
| Keamanan Akses, Peran, Batas Waktu, Excel/NIS, Optimasi Gambar | **Lulus (42/42)** | Seluruh pengujian keamanan akses, peran jenjang, batas waktu sesi, dan gambar lulus |
| Pengujian Impor & Integrasi PORSIS (`BatchRegistrationImporterTest` & `PorsisIntegrationTest`) | **Lulus (18/18)** | Sudah diperbarui mengikuti aturan beda kampus (Poin 1) dan verifikasi sesi PORSIS |

**Total Hasil Pengujian:** **60 pengujian dijalankan → 60 Lulus (100%), 388 asersi berhasil.**

---

## 4. Analisis Keamanan & Kesiapan Produksi

### Hal yang Sudah Baik (Aman)
1. **Privasi Data Orang Tua Terlindungi:** Halaman hasil pendaftaran (`/pendaftaran/hasil/{number}`), unduh PDF Bukti, Surat Observasi, SK Hasil Observasi, dan formulir PORSIS tidak dapat dibuka langsung hanya dengan menebak alamat tautan — wajib verifikasi tanggal lahir terlebih dahulu.
2. **Penyimpanan SK Hasil Observasi Secara Privat:** File pindai SK disimpan di `storage/app/sk-hasil/` (penyimpanan lokal privat), bukan di folder `public/`, sehingga tidak bisa dibuka langsung lewat alamat tautan umum tanpa verifikasi.
3. **Pemisahan Hak Akses Admin:** Admin jenjang hanya dapat melihat, mengubah, dan mencatat pembayaran untuk jenjang yang menjadi tanggung jawabnya.
4. **Perlindungan Terhadap Serangan Umum:** Perlindungan CSRF aktif, pembatasan jumlah percobaan (*rate limiting*) pada formulir pendaftaran dan cek status, akun admin otomatis keluar jika tidak aktif dalam waktu tertentu (`AdminInactivityTimeout`), serta aktivitas penting tercatat di `AuditLogger`.

### Catatan yang Perlu Diperhatikan Sebelum Dipasang ke Server
1. **Aktifkan Penjadwalan Otomatis (*Cron Job*) di Server untuk Cadangan Harian:** Aplikasi sudah dilengkapi perintah `php artisan pormin:backup --keep=14` yang terjadwal setiap hari pukul **02:00** untuk mencadangkan basis data + folder `storage/app/sk-hasil`, `public/uploads`, dan `storage/app/public` ke `storage/app/backups/`. Di server/hosting, cukup tambahkan 1 baris *cron job*: `* * * * * php /path/ke/pormin/artisan schedule:run >> /dev/null 2>&1`.
2. **Kunci API WhatsApp Fonnte:** Jika memakai layanan otomatis `fonnte`, pastikan token disimpan melalui menu **Pengaturan Website** (bukan ditulis di dalam kode program) dan diuji kirim ke 1 nomor panitia setelah server aktif.

---

## 5. Daftar Periksa Wajib Sebelum Pasang ke Server (*Checklist*)

- [ ] **Kebutuhan Server:** Pastikan server/hosting menjalankan **PHP 8.3 atau lebih baru** dengan ekstensi PHP aktif: `pdo_mysql`, `mbstring`, `xml`, `gd` atau `imagick`, `zip` (untuk Excel `.xlsx`), dan `fileinfo`.
- [ ] **Pengaturan File `.env` Produksi:**
  - `APP_ENV=production`
  - `APP_DEBUG=false` *(wajib `false` agar pesan galat teknis tidak tampil ke pengguna)*
  - `APP_URL=https://domain-sekolah.sch.id` *(wajib menggunakan HTTPS)*
  - Basis data MySQL produksi serta `SESSION_SECURE_COOKIE=true` (jika sudah memakai HTTPS).
- [ ] **Migrasi & Optimasi Laravel di Server:**
  - Jalankan `php artisan migrate --force`
  - Jalankan `php artisan storage:link` *(jika ada berkas publik di storage yang digunakan)*
  - Pastikan folder `storage/` dan `bootstrap/cache/` memiliki izin tulis (`chmod -R 775 storage bootstrap/cache`).
  - Jalankan `php artisan config:cache`, `php artisan route:cache`, dan `php artisan view:cache`.
- [ ] **Uji Coba Langsung Setelah Server Aktif:**
  - Uji 1 kali pendaftaran murid baru dan 1 kali jalur alumni (lalu hapus data uji coba tersebut).
  - Uji masuk sebagai Admin Utama dan Admin Jenjang, tandai lunas tunai Rp 300.000, tandai lunas Daftar Ulang, unggah file pindai SK, dan pastikan orang tua dapat mengunduh SK tersebut dengan lancar.
