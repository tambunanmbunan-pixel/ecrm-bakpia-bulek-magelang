README PENGUMPULAN WORKSHEET 6
Website e-CRM Usaha Bakpia Tradisional Bulek Magelang

Nama Sistem
Website e-CRM Usaha Bakpia Tradisional Bulek Magelang

Repository GitHub
https://github.com/tambunanmbunan-pixel/ecrm-bakpia-bulek-magelang

Tools dan versi yang diverifikasi
- PHP 8.2.12
- Composer 2.9.5
- Laravel 11.57.2
- MySQL/MariaDB 10.4.32-MariaDB (XAMPP)
- Node.js v26.5.1
- npm 11.17.0
- Vite 5.4.21

Persiapan
1. Pasang XAMPP, PHP 8.2, Composer, Node.js, dan Git.
2. Nyalakan layanan MySQL/MariaDB XAMPP.
3. Clone repository dan masuk ke folder proyek:
   git clone https://github.com/tambunanmbunan-pixel/ecrm-bakpia-bulek-magelang.git
   cd ecrm-bakpia-bulek-magelang
4. Pasang dependensi PHP:
   composer install
5. Salin konfigurasi lingkungan:
   copy .env.example .env
6. Edit .env agar sesuai dengan database lokal:
   APP_NAME="e-CRM Bakpia Bulek Magelang"
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000
   APP_LOCALE=id
   APP_FALLBACK_LOCALE=id
   APP_FAKER_LOCALE=id_ID
   APP_TIMEZONE=Asia/Jakarta
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ecrm_bakpia_bulek
   DB_USERNAME=root
   DB_PASSWORD=
7. Buat database kosong bernama ecrm_bakpia_bulek melalui phpMyAdmin.
8. Siapkan database dengan salah satu cara berikut:
   A. Import database/ecrm_bakpia_bulek.sql melalui phpMyAdmin; atau
   B. Jalankan php artisan migrate --seed
9. Buat application key:
   php artisan key:generate
10. Pasang dan build aset frontend (PowerShell Windows):
    npm.cmd install
    npm.cmd run build
11. Jalankan website:
    php artisan serve
12. Buka http://127.0.0.1:8000

Akun demo
Semua akun di bawah menggunakan kata sandi: password123

Pelanggan
- URL login: http://127.0.0.1:8000/login
- Email: sari@pelanggan.id
- Role: pelanggan

Admin / Kasir
- URL login: http://127.0.0.1:8000/staff/login
- Email: admin@bakpiabulek.id
- Role: admin

Owner
- URL login: http://127.0.0.1:8000/staff/login
- Email: owner@bakpiabulek.id
- Role: owner

Akun demo di atas diverifikasi berhasil masuk melalui form login pelanggan atau staf yang sesuai.
Hak akses Admin (/admin/*) dan Owner (/owner/*) dipisahkan berdasarkan role.

Pengujian terakhir
php artisan test
Hasil: 15 passed (224 assertions).

Catatan
- QRIS pada proyek ini adalah simulasi presentasi dan tidak memproses pembayaran nyata.
- Gunakan database dump terlampir untuk memulihkan struktur dan data saat ini, atau jalankan migrasi dan seeder untuk membuat data demo baru.
