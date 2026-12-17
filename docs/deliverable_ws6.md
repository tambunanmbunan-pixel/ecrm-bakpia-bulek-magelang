# Bahan Pengumpulan Worksheet 6
## Implementasi Progres 2 dan Pengujian

**Nama sistem:** Website e-CRM Usaha Bakpia Tradisional Bulek Magelang  
**Kelompok:** Summa Cumlaude — Kelas 12D, Sistem Informasi UMBY  
**Repository:** https://github.com/tambunanmbunan-pixel/ecrm-bakpia-bulek-magelang  
**Status pengujian:** 15 tes otomatis lulus, 224 assertions (`php artisan test`). Empat skenario input tidak valid tercakup di tabel D4.

---

## D1. Tabel Progres Kumulatif

| No. | Fitur / Halaman | Strategi CRM | Status | Progres | Bukti Gambar | PIC |
| :-: | :--- | :--- | :---: | :-: | :---: | :--- |
| 1 | Beranda: profil usaha, produk unggulan, testimoni, lokasi, dan lead capture | Acquiring | Selesai | 100% | Gambar 8 | Latifa Arif Fatunisa; Muhammad Farhan Tambunan |
| 2 | Produk / Layanan: katalog, stok, detail produk dan lokasi | Acquiring | Selesai | 100% | Gambar 9 | Cinthia Klaricha Pebrin; Muhammad Farhan Tambunan |
| 3 | Detail produk, keranjang, cross-selling, checkout dan QRIS simulasi | Acquiring, Enhancing | Selesai | 100% | Gambar 3, 10 | Kurnia Fadia Nasywa; Cinthia Klaricha Pebrin |
| 4 | Registrasi dan Login Pelanggan / Staf | Acquiring | Selesai | 100% | Gambar 11 | Kurnia Fadia Nasywa |
| 5 | Profil, level membership, riwayat pesanan dan struk | Enhancing, Retaining | Selesai | 100% | Gambar 12 | Cinthia Klaricha Pebrin; Latifa Arif Fatunisa |
| 6 | Testimoni publik, rating 1–5, moderasi dan bonus +5 poin | Retaining | Selesai | 100% | Gambar 1 | Latifa Arif Fatunisa |
| 7 | Pengaduan bertiket, status, dan balasan Admin | Retaining | Selesai | 100% | Gambar 2, 4 | Latifa Arif Fatunisa; Kurnia Fadia Nasywa |
| 8 | Dashboard CRM Admin dan Executive Owner | Enhancing, Retaining | Selesai | 100% | Gambar 5, 6 | Kurnia Fadia Nasywa; Muhammad Farhan Tambunan; Latifa Arif Fatunisa |
| 9 | Loyalty Point, voucher, dan Membership Silver/Gold/Platinum | Retaining | Selesai | 100% | Gambar 7 | Cinthia Klaricha Pebrin |
| 10 | Kasir POS, stok, dan rekomendasi Cross-Selling | Enhancing | Selesai | 100% | Gambar 13 | Kurnia Fadia Nasywa; Muhammad Farhan Tambunan |

**Rata-rata progres:** 100% (di atas target minimal 90%). Persentase menunjukkan status implementasi berdasarkan fitur dan pengujian; bukti gambar pada D2 perlu diambil dari aplikasi untuk lampiran Word.

---

## D2. Urutan Screenshot, Caption, dan Narasi CRM

Ambil screenshot pada server lokal setelah masuk dengan akun yang disebutkan. Tampilkan URL atau judul halaman bila membantu pemeriksa mengenali alur. Simpan gambar dengan nama `WS6-Gambar-01` sampai `WS6-Gambar-13`.

### Screenshot wajib Worksheet 6

1. **Gambar 1 — Form Ulasan dan Daftar Testimoni Member (`/member/testimoni`).** Login sebagai `sari@pelanggan.id`. Tampilkan pilihan pesanan selesai, pemilih bintang, tombol kirim, dan daftar ulasan. **Narasi:** Umpan balik sesudah transaksi dan bonus poin memperkuat Retaining; ulasan terverifikasi juga menjadi bukti sosial bagi calon pelanggan.
2. **Gambar 2 — Form Keluhan dan Riwayat Tiket (`/member/pengaduan`).** Tampilkan kategori, judul, isi, kode tiket, dan status `open` atau tiket yang sudah pernah dikirim. **Narasi:** Pencatatan keluhan bertiket membantu Retaining karena pelanggan dapat melacak tindak lanjut dan memperoleh jawaban resmi.
3. **Gambar 3 — QRIS Simulasi saat Checkout / Struk.** Login pelanggan, pilih QRIS, selesaikan checkout, lalu tampilkan kartu QRIS pada struk beserta nama merchant, NMID simulasi, nominal, timer, dan tombol simulasi konfirmasi. **Narasi:** Checkout terhubung ke pesanan dan stok; konfirmasi simulasi menandai pembayaran lunas dan mengkreditkan poin. Fitur ini mendukung Enhancing dan Retaining.
4. **Gambar 4 — Kelola Keluhan Admin (`/admin/keluhan`).** Login sebagai `admin@bakpiabulek.id`. Tampilkan tiket masuk, status, isian balasan, dan kontrol status `diproses` / `selesai`. **Narasi:** Admin memiliki antrean penanganan yang terukur; balasan tercatat pada tiket pelanggan.
5. **Gambar 5 — Dashboard CRM Admin (`/admin/dashboard`).** Tampilkan KPI operasional, pelanggan/leads, pesanan, stok, keluhan, produk terfavorit dan modul kasir. **Narasi:** Data terpusat mendukung Enhancing melalui pemantauan stok dan transaksi, sekaligus mempercepat tindak lanjut pelanggan.
6. **Gambar 6 — Executive Dashboard Owner (`/owner/dashboard`).** Login sebagai `owner@bakpiabulek.id`. Tampilkan KPI, grafik tren dan perbandingan varian. **Narasi:** Analitik omzet, boks terjual, pelanggan dan repeat order membantu keputusan kapasitas produksi; ini mendukung Enhancing dan Retaining.
7. **Gambar 7 — Katalog Penukaran Poin (`/member/poin`).** Tampilkan saldo, progres level, pilihan voucher 100 dan 250 poin, serta voucher aktif. **Narasi:** Reward dan membership berjenjang memberi alasan bagi pelanggan untuk melakukan pembelian ulang (Retaining).

### Screenshot pendukung progres kumulatif

8. **Gambar 8 — Beranda (`/`).** Tampilkan produk unggulan, promo, testimoni, lokasi dan form lead. **Narasi:** Informasi publik dan lead capture mendukung Acquiring.
9. **Gambar 9 — Katalog dan Lokasi (`/katalog`).** Tampilkan varian, harga, stok dan informasi lokasi. **Narasi:** Katalog mandiri mengurangi hambatan calon pelanggan (Acquiring).
10. **Gambar 10 — Detail Produk dan Keranjang (`/produk/{slug}`, `/keranjang`).** Tampilkan pemilihan jumlah, rekomendasi cross-selling, ringkasan dan total. **Narasi:** Rekomendasi varian meningkatkan nilai pesanan (Enhancing).
11. **Gambar 11 — Registrasi / Login (`/login`, `/staff/login`).** Tampilkan bonus +20 poin pada registrasi atau gerbang login role yang terpisah. **Narasi:** Registrasi pelanggan mendukung Acquiring; pemisahan staf menjaga proses internal.
12. **Gambar 12 — Profil, Riwayat dan Struk (`/member/dashboard`).** Tampilkan status pesanan, saldo/level poin, dan rincian riwayat. **Narasi:** Visibilitas manfaat dan transaksi mendukung Enhancing dan Retaining.
13. **Gambar 13 — POS Kasir QRIS / Cross-Selling (`/admin/dashboard`).** Pilih QRIS pada panel POS, sertakan rekomendasi yang muncul bila memenuhi kondisi. **Narasi:** POS menyinkronkan stok toko dengan database; cross-selling mendukung Enhancing.

---

## D3. Traceability Rancangan — Implementasi

| Use Case | Kebutuhan / Rancangan | Implementasi Aktual | Status | Keterangan |
| :--- | :--- | :--- | :---: | :--- |
| UC-01 | Registrasi, Login, role dan bonus pendaftaran | `/register`, `/login`, `/staff/login`, `AuthController`, middleware role | Selesai | Akun baru mendapat +20 poin dan tier Silver; akses staf dipisahkan. |
| UC-02 | Katalog produk dan lokasi | `/`, `/katalog`, `/produk/{slug}`, `HomeController`, `CatalogController` | Selesai | Informasi produk, stok, lokasi dan lead capture tersedia publik. |
| UC-03 | Keranjang, checkout, pre-order, promo, stok dan pembayaran | `/keranjang`, `/checkout`, struk, `CartController`, `CheckoutService` | Selesai | Checkout memerlukan akun pelanggan; stok dipotong atomik; QRIS demo menunggu konfirmasi. |
| UC-04 | Profil, riwayat transaksi, poin, reward dan membership | `/member/dashboard`, `/member/poin`, `MemberController`, `LoyaltyService` | Selesai | Saldo/mutasi poin, tier dan voucher; kode voucher diterapkan di checkout. |
| UC-05 | Testimoni dan rating setelah pesanan selesai | `/member/testimoni`, `/ulasan`, modul moderasi Admin | Selesai | Rating 1–5, satu ulasan per pesanan dan bonus +5 poin; publik hanya melihat ulasan disetujui. |
| UC-06 | Tiket pengaduan dan respon resmi | `/member/pengaduan`, `/admin/keluhan` | Selesai | Tiket berstatus awal `open`, alur `open` → `diproses` → `selesai`, balasan tersimpan dan tampil ke pelanggan. |
| UC-07 | Kelola pelanggan dan lead | `/admin/pelanggan`, impor CSV, konversi lead | Selesai | Admin mencari, mengelola, mengimpor, dan mengonversi lead menjadi pelanggan. |
| UC-08 | Operasional pesanan, POS, stok, promo dan kampanye | `/admin/pesanan`, `/admin/produk`, `/admin/dashboard`, `/admin/promo` | Selesai | POS memotong stok, merekomendasikan cross-selling, dan menyediakan pembayaran QRIS simulasi. |
| UC-09 | Dashboard eksekutif dan laporan | `/owner/dashboard`, `/owner/laporan`, `/owner/export/csv` | Selesai | KPI, tren penjualan, perbandingan varian dan ekspor laporan tersedia untuk role owner. |

---

## D4. Tabel Pengujian Black Box

Seluruh hasil berikut berasal dari Feature Test Laravel terhadap MySQL lokal `ecrm_bakpia_bulek`. Empat skenario input invalid diberi penanda **Tidak Valid** pada input; semuanya ditolak sesuai hasil yang diharapkan.

| No. | Fitur | Skenario Uji | Input | Hasil Diharapkan | Hasil Aktual | Status |
| :-: | :--- | :--- | :--- | :--- | :--- | :---: |
| 1 | Registrasi | Pendaftaran akun pelanggan valid | Nama, email baru, nomor WhatsApp valid, sandi dan konfirmasi sesuai | Akun role pelanggan, tier Silver, +20 poin dan mutasi tersimpan | Akun dibuat, bonus +20 poin tercatat; diuji `Progres1FlowTest::registration_grants_20_points_and_prevents_duplicates`. | Lulus |
| 2 | Registrasi — Tidak Valid | Mendaftar ulang memakai email dan nomor WhatsApp yang baru saja terdaftar | Email `member.baru@example.com`, WA `081234509876` (**Tidak Valid: duplikat**) | Form ditolak dengan validasi email/nomor; tidak membuat akun duplikat | Validasi email/nomor duplikat menghentikan registrasi; diuji `registration_grants_20_points_and_prevents_duplicates`. | Lulus |
| 3 | Login — Tidak Valid | Login pelanggan dengan kata sandi keliru | `sari@pelanggan.id`, sandi `sandi-salah` (**Tidak Valid**) | Kembali ke `/login` dengan pesan kredensial salah | Dialihkan ke `/login`, error validasi tersedia; diuji `invalid_password_stays_on_customer_login_with_error`. | Lulus |
| 4 | Akses tanpa login | Guest membuka Checkout, halaman kirim ulasan dan pengaduan | Tanpa sesi login | Dialihkan ke login dengan pesan; intent mengarah kembali ke fitur | Ketiga halaman terlindungi dan memberi `access_notice`; diuji pada akses guest. | Lulus |
| 5 | Checkout QRIS | Checkout sukses, lihat QR, konfirmasi pembayaran dua kali | Keranjang Kacang Hijau + Ubi Ungu, metode QRIS | Pesanan tersimpan, stok berkurang, QR simulasi tampil, pembayaran `paid`, poin sesuai total dan tidak ganda | QR muncul; poin +130 setelah konfirmasi, status/`paid_at` tercatat dan konfirmasi ulang tidak menggandakan poin; diuji pada checkout QRIS. | Lulus |
| 6 | Checkout stok — Tidak Valid | Stok berubah setelah barang dimasukkan ke keranjang | Keranjang 2 boks; stok menjadi 1 sebelum checkout (**Tidak Valid: stok kurang**) | Pesanan ditolak, pesan sisa stok tampil, stok dan jumlah pesanan tetap aman | Checkout dialihkan ke keranjang dengan pesan stok tidak cukup; tidak membuat order; diuji `checkout_rejects_stock_that_changed_after_cart_addition`. | Lulus |
| 7 | Testimoni | Member mengirim ulasan rating 1–5 pada pesanan selesai | Pesanan milik sendiri berstatus selesai, rating 5 dan komentar valid | Testimoni tersimpan dan bonus +5 poin masuk satu kali | Ulasan tampil di portal member, tersimpan dan poin bertambah +5; diuji pada alur retaining member. | Lulus |
| 8 | Pengaduan | Pelanggan membuat tiket baru | Kategori, judul dan isi valid | Kode tiket unik berstatus awal `open`; terlihat pada halaman Admin | Tiket `open` tersimpan dan kode tampil di `/admin/keluhan`; diuji pada alur retaining member. | Lulus |
| 9 | Tindak lanjut Admin | Admin merespons tiket pelanggan | Balasan resmi, status `selesai` | Status berubah dan balasan dapat dilihat pelanggan | Status selesai; pelanggan melihat balasan pada portal pengaduan; diuji di alur Admin dan member. | Lulus |
| 10 | Penukaran poin | Menukar 100 poin untuk voucher diskon | Saldo 240 poin, reward `voucher_5k` | Saldo berkurang 100, kode voucher Rp5.000 terbit | Saldo menjadi 140 poin dan kode `VCR-5K-*` tersimpan; diuji pada alur retaining member. | Lulus |
| 11 | Penukaran poin — Tidak Valid | Menukar reward gratis boks ketika saldo kurang | Saldo 140 poin setelah penukaran; reward 250 poin (**Tidak Valid: saldo kurang**) | Penukaran ditolak dan saldo tidak berubah | Permintaan ditolak dengan pesan saldo belum mencukupi; diuji pada alur retaining member. | Lulus |
| 12 | RBAC | Pelanggan mencoba membuka panel Admin dan Owner | Role `pelanggan`, URL `/admin/dashboard`, `/owner/dashboard` | Akses ditolak atau dialihkan ke dashboard pelanggan | Kedua URL dialihkan ke `/member/dashboard`; role owner juga ditolak pada panel Admin dan sebaliknya. | Lulus |

**Ringkasan eksekusi:** `php artisan test` — **15 passed (224 assertions)**. Build frontend: `npm.cmd run build` berhasil. Migrasi database berhasil diterapkan.

---

## D5. Salinan Isi README.txt

Salin isi blok berikut ke berkas terpisah `README.txt` di root proyek.

```text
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
```
