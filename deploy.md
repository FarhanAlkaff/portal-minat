# Panduan Lengkap Deploy PORMIN ke Ubuntu Server via GitHub

Panduan ini menjelaskan langkah demi langkah cara mengunggah project **PORMIN** dari laptop (Windows/Laragon) ke **GitHub**, lalu menghubungkan **GitHub ke Ubuntu Server** agar ke depannya setiap kali ada perbaikan/fitur baru, Anda cukup `git push` dan server langsung terbarui dengan mudah.

---

## Gambaran Besar Alurnya

```text
[Laptop Anda]  ──(git push)──▶  [GitHub Repository]  ──(git pull / Auto-Deploy)──▶  [Ubuntu Server]
```

Keuntungan alur ini:
- Anda **tidak perlu upload file ZIP manual** lewat FileZilla/WinSCP setiap kali ada update.
- Riwayat perubahan kode tersimpan aman di GitHub.
- Folder data penting di server (`.env`, foto PORSIS, file scan SK, dan backup database) **aman dan tidak tertimpa** saat update.

---

## Tahap 1: Upload Project dari Laptop ke GitHub

### 1.1. Pastikan File Sensitif Tidak Ikut Ter-upload
Pastikan di file `.gitignore` sudah tercantum:
- `/vendor`
- `/node_modules`
- `.env`
- `/storage/*.key`
- `/storage/app/backups`
- `/storage/app/sk-hasil`
- `/public/uploads` *(opsional, agar file unggahan lokal tidak ikut terbawa ke server)*

> **Penting:** File `.env` **TIDAK BOLEH** masuk ke GitHub karena berisi password database dan kunci rahasia aplikasi (`APP_KEY`).

### 1.2. Buat Repository Baru di GitHub
1. Buka GitHub (`https://github.com`), login, lalu klik **New Repository**.
2. Beri nama misalnya `pormin-alazhar` dan pilih **Private** (disarankan agar kode sekolah tetap tertutup).
3. Jangan centang *Add a README* atau *.gitignore* (karena di laptop sudah ada). Klik **Create repository**.

### 1.3. Push Kode dari Laptop ke GitHub
Buka Terminal / PowerShell di folder project `c:\laragon\www\PORMIN\pormin`, lalu jalankan perintah berikut secara berurutan:

```powershell
git init
git add .
git commit -m "Initial commit PORMIN siap deploy"
git branch -M main
git remote add origin https://github.com/USERNAME_ANDA/pormin-alazhar.git
git push -u origin main
```

*(Jika diminta login GitHub di browser/token, ikuti instruksi loginnya).*

---

## Tahap 2: Persiapan Awal Ubuntu Server (Cukup Dilakukan 1 Kali)

Masuk ke Ubuntu Server melalui SSH dari laptop Anda:
```bash
ssh root@IP_SERVER_ANDA
```

### 2.1. Update Sistem & Install Paket Dasar
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y git unzip curl software-properties-common nginx mysql-server
```

### 2.2. Install PHP 8.3 dan Ekstensi yang Dibutuhkan PORMIN
PORMIN membutuhkan **PHP 8.3+** beserta ekstensi untuk MySQL, PDF (DomPDF), Excel (PhpSpreadsheet), dan ZIP (Backup):
```bash
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install -y php8.3-fpm php8.3-cli php8.3-mysql php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip php8.3-gd php8.3-bcmath php8.3-intl
```

Cek versi PHP:
```bash
php -v
```
Pastikan muncul **PHP 8.3.x**.

### 2.3. Install Composer
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer --version
```

### 2.4. Buat Database MySQL di Server
Masuk ke MySQL:
```bash
sudo mysql
```
Lalu jalankan perintah SQL berikut (ganti `PASSWORD_KUAT_ANDA` dengan password pilihan Anda):
```sql
CREATE DATABASE pormin_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'pormin_user'@'localhost' IDENTIFIED BY 'PASSWORD_KUAT_ANDA';
GRANT ALL PRIVILEGES ON pormin_db.* TO 'pormin_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

## Tahap 3: Hubungkan GitHub ke Ubuntu Server

Agar Ubuntu Server bisa menarik (*pull*) kode dari repository GitHub **Private** tanpa harus ketik password berulang kali, kita gunakan **SSH Deploy Key**.

### 3.1. Buat SSH Key di Ubuntu Server
```bash
ssh-keygen -t ed25519 -C "deploy-pormin-server" -f ~/.ssh/id_ed25519 -N ""
cat ~/.ssh/id_ed25519.pub
```
Salin seluruh teks yang muncul (diawali `ssh-ed25519 ...`).

### 3.2. Pasang Key di GitHub Repository
1. Buka repository `pormin-alazhar` di GitHub.
2. Masuk ke menu **Settings** → **Deploy keys** → **Add deploy key**.
3. Isi **Title**: `Ubuntu Production Server`.
4. Tempel key tadi di kolom **Key** → klik **Add key**.

### 3.3. Clone Project ke Folder `/var/www/pormin`
Di Ubuntu Server, jalankan:
```bash
sudo mkdir -p /var/www/pormin
sudo chown -R $USER:$USER /var/www/pormin
git clone git@github.com:USERNAME_ANDA/pormin-alazhar.git /var/www/pormin
cd /var/www/pormin
```

---

## Tahap 4: Instalasi & Konfigurasi PORMIN di Server

Di dalam folder `/var/www/pormin`:

### 4.1. Install Library PHP
```bash
composer install --no-dev --optimize-autoloader
```

### 4.2. Buat & Atur File `.env` Produksi
Salin dari contoh `.env` atau buat baru:
```bash
cp .env.example .env
php artisan key:generate
nano .env
```
Sesuaikan bagian penting berikut di dalam `.env`:
```env
APP_NAME="PORMIN Al-Azhar Cairo Palembang"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://pormin.namadomainsekolah.sch.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pormin_db
DB_USERNAME=pormin_user
DB_PASSWORD=PASSWORD_KUAT_ANDA

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
```
*(Simpan di nano: tekan `Ctrl + O`, `Enter`, lalu `Ctrl + X`).*

### 4.3. Jalankan Migrasi Database & Link Storage
```bash
php artisan migrate --force
php artisan storage:link
```
*(Jika ingin mengisi data awal user admin & master data dari seeder, jalankan `php artisan db:seed --force` — cukup 1x saat awal).*

### 4.4. Atur Hak Akses Folder & Optimasi Cache
```bash
sudo mkdir -p /var/www/pormin/storage/app/sk-hasil
sudo mkdir -p /var/www/pormin/storage/app/backups
sudo mkdir -p /var/www/pormin/public/uploads
sudo chown -R www-data:www-data /var/www/pormin/storage /var/www/pormin/bootstrap/cache /var/www/pormin/public/uploads
sudo chmod -R 775 /var/www/pormin/storage /var/www/pormin/bootstrap/cache /var/www/pormin/public/uploads

php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Tahap 5: Atur Web Server Nginx & HTTPS (SSL Gratis)

### 5.1. Buat Konfigurasi Nginx
```bash
sudo nano /etc/nginx/sites-available/pormin
```
Isi dengan konfigurasi berikut (ganti `pormin.namadomainsekolah.sch.id` dengan domain/subdomain Anda):
```nginx
server {
    listen 80;
    server_name pormin.namadomainsekolah.sch.id;
    root /var/www/pormin/public;

    index index.php index.html;
    client_max_body_size 15M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~ /\.ht {
        deny all;
    }
}
```
Aktifkan konfigurasi & restart Nginx:
```bash
sudo ln -s /etc/nginx/sites-available/pormin /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### 5.2. Pasang HTTPS (SSL Certbot Gratis)
```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d pormin.namadomainsekolah.sch.id
```
Ikuti petunjuk di layar (pilih redirect HTTP ke HTTPS). Setelah selesai, website sudah bisa diakses lewat `https://pormin.namadomainsekolah.sch.id`.

---

## Tahap 6: Aktifkan Cadangan Harian Otomatis (Backup)

PORMIN sudah memiliki perintah `php artisan pormin:backup --keep=14` yang terjadwal setiap hari pukul **02:00** untuk mencadangkan database MySQL serta folder `storage/app/sk-hasil`, `public/uploads`, dan `storage/app/public`.

Aktifkan penjadwalan Laravel di Ubuntu Server:
```bash
sudo crontab -u www-data -e
```
Tambahkan 1 baris ini di bagian paling bawah, lalu simpan:
```cron
* * * * * cd /var/www/pormin && php artisan schedule:run >> /dev/null 2>&1
```

---

## Tahap 7: Cara Update Aplikasi ke Depannya (Pilih Salah Satu)

### Opsi A: Update Manual Cepat (1 Perintah di Server)
Buat skrip `/var/www/pormin/deploy.sh` di Ubuntu Server:
```bash
nano /var/www/pormin/deploy.sh
```
Isi:
```bash
#!/bin/bash
set -e
cd /var/www/pormin

echo ">>> Menarik kode terbaru dari GitHub..."
git pull origin main

echo ">>> Update library & migrasi database..."
composer install --no-dev --optimize-autoloader
php artisan migrate --force

echo ">>> Bersihkan & perbarui cache..."
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo ">>> Pastikan hak akses folder..."
sudo chown -R www-data:www-data storage bootstrap/cache public/uploads

echo ">>> Selesai! Aplikasi sudah diperbarui."
```
Beri izin eksekusi:
```bash
chmod +x /var/www/pormin/deploy.sh
```
**Setiap kali ada update di masa depan:**
1. Di laptop: `git add .` → `git commit -m "pesan update"` → `git push`
2. Di server: cukup ketik `./deploy.sh`

---

### Opsi B: Otomatis Penuh via GitHub Actions (Push = Langsung Update Server)
Jika ingin **tanpa perlu SSH ke server sama sekali** saat update:

1. Di Ubuntu Server, buat user/SSH key khusus atau pakai key server yang ada (tambahkan public key-nya ke `~/.ssh/authorized_keys` di server).
2. Di GitHub Repository → **Settings** → **Secrets and variables** → **Actions** → **New repository secret**, tambahkan:
   - `SERVER_HOST`: IP Ubuntu Server Anda
   - `SERVER_USER`: user SSH (mis. `ubuntu` atau `root`)
   - `SERVER_SSH_KEY`: isi **private key** SSH untuk login ke server
3. Buat file `.github/workflows/deploy.yml` di project Anda:
```yaml
name: Auto Deploy PORMIN ke Ubuntu Server

on:
  push:
    branches: [ main ]

jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
      - name: Jalankan Deploy via SSH
        uses: appleboy/ssh-action@v1.0.3
        with:
          host: ${{ secrets.SERVER_HOST }}
          username: ${{ secrets.SERVER_USER }}
          key: ${{ secrets.SERVER_SSH_KEY }}
          script: |
            cd /var/www/pormin
            git pull origin main
            composer install --no-dev --optimize-autoloader
            php artisan migrate --force
            php artisan optimize:clear
            php artisan config:cache
            php artisan route:cache
            php artisan view:cache
```
Dengan cara ini, **setiap kali Anda `git push origin main` dari laptop**, GitHub otomatis masuk ke Ubuntu Server dan menjalankan pembaruan dalam hitungan detik.

---

## Ringkasan Cepat Sehari-hari
1. Edit / tambah fitur di laptop → uji lokal → `git add . && git commit -m "..." && git push`.
2. Jika pakai **Opsi A**, buka SSH server lalu jalankan `./deploy.sh`.
3. Jika pakai **Opsi B**, tunggu ~30 detik dan website otomatis terbarui.
4. Data penting di server (database MySQL, `.env`, foto PORSIS, file scan SK) **tetap aman tidak akan hilang**.

---

## Opsi Tambahan: Jika Menyerahkan Proses Deploy ke Pihak Ketiga

Jika Anda mempercayakan proses pemasangan ke Ubuntu Server kepada pihak ketiga (vendor / teknisi / freelancer), berikut langkah-langkah yang **Anda lakukan** agar prosesnya lancar sekaligus tetap aman bagi sekolah:

### 1. Yang Anda Siapkan & Berikan ke Pihak Ketiga
1. **Upload Kode ke GitHub Milik Sekolah/Anda Terlebih Dahulu:**
   - Pastikan repository GitHub (`pormin-alazhar`) dibuat di **akun GitHub milik Anda/sekolah** (bukan akun pribadi vendor), lalu lakukan `git push` dari laptop Anda.
   - Undang pihak ketiga lewat **Settings → Collaborators → Add people** (atau cukup buatkan **Deploy Key** read-only jika mereka hanya butuh menarik kode ke server).
2. **Siapkan Akses Server & Domain:**
   - Berikan IP Ubuntu Server dan akses SSH sementara (lebih aman buatkan user SSH khusus untuk mereka, atau siapkan password sementara yang akan Anda ganti setelah selesai).
   - Arahkan DNS domain/subdomain (misal `A record` untuk `pormin.namadomainsekolah.sch.id` ke IP Ubuntu Server) atau berikan akses DNS sementara untuk pemasangan SSL.
3. **Berikan Panduan Kebutuhan Aplikasi (Cukup Kirim File `deploy.md` & `Review_before_deploy.md` Ini):**
   - Informasikan bahwa aplikasi membutuhkan **PHP 8.3+**, **MySQL**, **Nginx**, **HTTPS (SSL)**, ekstensi `zip`/`gd`/`mbstring`/`xml`/`pdo_mysql`, dan aktivasi `cron` untuk `php artisan schedule:run`.

### 2. Yang JANGAN Diberikan Sembarangan (Demi Keamanan)
- **Jangan** berikan password akun GitHub utama Anda atau akun email utama sekolah.
- **Jangan** berikan password login Super Admin PORMIN yang dipakai produksi (biarkan mereka memakai akun sementara atau minta mereka menyerahkan akses awal lalu Anda ganti).
- **Jangan** kirim token WhatsApp Fonnte aktif sebelum server selesai dipasang (Anda bisa mengisinya sendiri nanti lewat menu **Pengaturan Website** setelah serah terima).

### 3. Yang Wajib Anda Cek Saat Serah Terima (Setelah Pihak Ketiga Selesai)
1. **Website & Keamanan Dasar:**
   - Buka `https://domain-anda.sch.id` → pastikan sudah **HTTPS (ikon gembok)** dan tidak muncul error detail Laravel (`APP_DEBUG=false`).
   - Pastikan integrasi GitHub ke server sudah berjalan (minta mereka demokan **1x update lewat `git push`**).
2. **Uji Fitur Utama (5 Menit):**
   - Uji 1x pendaftaran baru, 1x cek pendaftaran, login **Super Admin**, tandai lunas Cash, dan uji upload/unduh file scan SK.
   - Pastikan *cron job* backup harian (`php artisan pormin:backup`) sudah aktif di server.
3. **Kunci Ulang Akses Setelah Serah Terima Selesai:**
   - **Ganti password SSH / hapus SSH key sementara** milik pihak ketiga di Ubuntu Server.
   - **Hapus akses Collaborator** pihak ketiga di GitHub (atau ubah ke *Read-only* jika masih ada kontrak maintenance).
   - **Ganti password akun Super Admin** PORMIN dan simpan baik-baik salinan file `.env` server.

