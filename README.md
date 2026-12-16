# Website e-CRM Usaha Bakpia Tradisional Bulek Magelang

Sistem **Electronic Customer Relationship Management (e-CRM)** berbasis web untuk mendigitalisasi akuisisi pelanggan (*Acquiring*), peningkatan nilai transaksi & operasional (*Enhancing*), serta program loyalitas & layanan pelanggan (*Retaining*) pada UMKM kuliner **Usaha Bakpia Tradisional Bulek Magelang** (Jl. Joyoningrat No.rt 06, RW.09, Karanggawang, Jumoyo, Kec. Salam, Kabupaten Magelang, Jawa Tengah 56484 — berdiri sejak 2018).

**Kelompok:** Summa Cumlaude (Kelas 12D — Sistem Informasi, Universitas Mercu Buana Yogyakarta)
1. **Kurnia Fadia Nasywa** (`241210002`) — Project Leader / Representative Owner
2. **Cinthia Klaricha Pebrin** (`241210003`) — Marketer / Lead Specialist
3. **Muhammad Farhan Tambunan** (`241210038`) — Desainer Grafis (UI/UX & UML)
4. **Latifa Arif Fatunisa** (`241210054`) — Content Writer & Analyst

---

## Ringkasan Fitur Utama

### 1. Sisi Publik & Pelanggan (`pelanggan`)
- **Beranda (`/`):** Hero banner Bakpia Tradisional Bulek, highlight produk unggulan dari MySQL, banner promo & bonus **+20 poin** member baru, testimoni terverifikasi, info lokasi, dan form **Lead Capture ("Minta Info / Pesan Hajatan")**.
- **Katalog & Lokasi (`/katalog`, `/produk/{slug}`):** Filter varian (`Kacang Hijau`, `Ubi Ungu`, `Paket Oleh-Oleh & Hajatan`), pencarian, stok harian *real-time*, detail komposisi & daya tahan, embed Google Maps Dusun Karanggawang, dan tombol langsung WhatsApp Admin.
- **Keranjang, Cross-Selling & Checkout (`/keranjang`):** Validasi stok otomatis, rekomendasi **Cross-Selling** 1-klik (`>= 3 boks` Kacang Hijau -> tambah 1 Ubi Ungu hemat Rp3.000), **Up-Selling** (`>= 15 boks` -> Paket Hantaran 20 Boks), input kode promo/voucher poin, diskon 10% member Gold/Platinum (`> 10 boks`), transaksi atomik `DB::transaction()` (potong stok, kredit poin kelipatan Rp10.000 = `+10 poin`, evaluasi tier), serta cetak **Struk Digital**.
- **Portal Member (`/member`):** 4 KPI ringkasan, progress bar tier (`Silver` -> `Gold` -> `Platinum`), riwayat pesanan & modal Struk Digital, tukar poin (`100 poin` = Rp5.000; `250 poin` = Gratis 1 Boks), kirim ulasan bintang 1–5 (`+5 poin`), tiket pengaduan, dan edit profil.

### 2. Panel Admin / Kasir / Marketer (`admin`)
- **Dashboard & Kasir POS Digital (`/admin/dashboard`):** 5 KPI harian, modul **Kasir POS** dengan prompt *Cross-Selling* otomatis, validasi pembayaran kurang & stok kurang, potong stok *real-time*, kredit poin member, dan cetak struk.
- **Manajemen Pesanan (`/admin/pesanan`):** Verifikasi & update status (`Pending` -> `Diproses` -> `Siap Diambil` -> `Selesai` / `Dibatalkan`).
- **Manajemen Produk & Stok (`/admin/produk`):** CRUD produk (termasuk upload foto) & update cepat stok harian.
- **Manajemen Pelanggan & Leads (`/admin/pelanggan`):** Filter segmen & tier, **Impor CSV Leads**, tombol **Konversi Lead menjadi Pelanggan**, dan tombol Follow-Up WhatsApp.
- **Keluhan & Moderasi Testimoni (`/admin/keluhan`):** Balas tiket keluhan resmi & moderasi ulasan.
- **Kampanye Promosi (`/admin/promo`):** CRUD promo, simulasi metrik (`Delivered`, `Opened`, `Clicked`, `Unopened`), dan generator broadcast WhatsApp.

### 3. Executive Dashboard Owner / Bulek (`owner`)
- **Dashboard Analitik (`/owner/dashboard`):** 5 KPI *real-time*, grafik tren penjualan, Donut Chart perbandingan **Kacang Hijau vs Ubi Ungu**, grafik performa kampanye, filter periode tanggal, serta **Ekspor Excel/CSV** (`/owner/export/csv`) dan **Ekspor PDF / Cetak** (`/owner/laporan`).

---

## Panduan Instalasi Lokal (XAMPP + Laravel 11)

1. **Prasyarat:**
   - PHP `8.2.x` (XAMPP)
   - Composer `2.x`
   - Node.js & npm (`npm.cmd` untuk Windows PowerShell)
   - MySQL / MariaDB aktif di port `3306`

2. **Konfigurasi Database & Environment:**
   - Buat database MySQL baru bernama **`ecrm_bakpia_bulek`**.
   - Salin `.env.example` menjadi `.env` (jika belum ada) dan pastikan konfigurasi berikut:
     ```env
     APP_LOCALE=id
     APP_TIMEZONE=Asia/Jakarta
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=ecrm_bakpia_bulek
     DB_USERNAME=root
     DB_PASSWORD=
     ```

3. **Instalasi Dependensi, Migrasi & Build Aset:**
   ```powershell
   composer install
   C:\xampp\php\php.exe artisan key:generate
   C:\xampp\php\php.exe artisan migrate:fresh --seed
   npm.cmd install
   npm.cmd run build
   ```

4. **Jalankan Server Lokal & Pengujian:**
   ```powershell
   C:\xampp\php\php.exe artisan serve
   # Buka di browser: http://127.0.0.1:8000

   # Jalankan seluruh pengujian otomatis:
   C:\xampp\php\php.exe artisan test
   ```

---

## Akun Demo Pengujian (Multi-Role)

Seluruh akun demo menggunakan kata sandi **`password123`** (tersedia juga tombol isi cepat & masuk langsung di halaman `/login`):

| Peran (`role`) | Nama Akun | Email | Keterangan |
| :--- | :--- | :--- | :--- |
| **Owner (`owner`)** | Ibu Hartini (Owner / Bulek) | `owner@bakpiabulek.id` | Executive Dashboard, Grafik & Ekspor Laporan |
| **Admin (`admin`)** | Rina Kusuma (Admin & Kasir) | `admin@bakpiabulek.id` | Panel Admin, Kasir POS, Stok, Leads CSV & Keluhan |
| **Pelanggan (`pelanggan`)** | Hendra Wijaya | `hendra@hajatan.id` | Platinum Member · `920 Poin` · Grosir Hajatan |
| **Pelanggan (`pelanggan`)** | Sari Wulandari | `sari@pelanggan.id` | Gold Member · `340 Poin` · Wisatawan |
| **Pelanggan (`pelanggan`)** | Ani Rahmawati | `ani@magelang.id` | Silver Member · `135 Poin` · Retail Lokal |

---

## Panduan Git Repository & Commit Anggota Kelompok (Syarat Worksheet 5)

Sesuai ketentuan **Worksheet 5** (minimal 5 commit dari akun anggota yang berbeda ke repository GitHub kelompok), ikuti urutan perintah berikut:

### 1. Inisialisasi & Push Awal (Kurnia Fadia Nasywa — Project Leader)
```bash
git init
git branch -M main
git remote add origin https://github.com/<username-github>/web-ecrm-bakpia-bulek.git

git config user.name "Kurnia Fadia Nasywa"
git config user.email "kurnia.fadia@example.com"
git add composer.json package.json .gitignore .env.example database/ app/Models/ app/Services/ app/Http/Middleware/
git commit -m "chore: inisialisasi Laravel 11, migrasi 9 tabel MySQL, seeder, LoyaltyService & RBAC"
git push -u origin main
```

### 2. Commit Anggota 2 — Desain UI/UX, Storefront Beranda & Katalog (Muhammad Farhan Tambunan)
```bash
git config user.name "Muhammad Farhan Tambunan"
git config user.email "farhan.tambunan@example.com"
git add designs/ public/images/ tailwind.config.js resources/css/ resources/views/layouts/ resources/views/storefront/home.blade.php resources/views/storefront/catalog.blade.php app/Http/Controllers/HomeController.php app/Http/Controllers/CatalogController.php
git commit -m "feat(ui): implementasi desain FigCraft, Beranda Lead Capture & Katalog Lokasi Maps"
git push origin main
```

### 3. Commit Anggota 3 — Keranjang, Cross-Selling, Checkout & Tukar Poin (Cinthia Klaricha Pebrin)
```bash
git config user.name "Cinthia Klaricha Pebrin"
git config user.email "cinthiaklaricha@gmail.com"
git add app/Services/CheckoutService.php app/Http/Controllers/CartController.php resources/views/storefront/product-detail.blade.php resources/views/storefront/cart.blade.php resources/views/storefront/receipt.blade.php
git commit -m "feat(cart): implementasi keranjang, cross-selling Rp3.000, checkout atomik & struk digital"
git push origin main
```

### 4. Commit Anggota 4 — Portal Member, Testimoni, Keluhan & Dokumentasi (Latifa Arif Fatunisa)
```bash
git config user.name "Latifa Arif Fatunisa"
git config user.email "latifa.arif@example.com"
git add app/Http/Controllers/MemberController.php resources/views/member/ docs/
git commit -m "feat(retaining): portal member, tukar poin, testimoni +5 poin, tiket keluhan & dokumentasi WS5"
git push origin main
```

### 5. Commit Anggota 1 (Commit ke-5) — Auth, Panel Admin POS, Executive Owner & Testing (Kurnia Fadia Nasywa)
```bash
git config user.name "Kurnia Fadia Nasywa"
git config user.email "kurniafadianasywa@gmail.com"
git add app/Http/Controllers/AuthController.php app/Http/Controllers/Admin/ app/Http/Controllers/Owner/ resources/views/auth/ resources/views/admin/ resources/views/owner/ routes/ tests/ README.md
git commit -m "feat(admin-owner): auth multi-role, kasir POS, impor CSV leads, dashboard owner & blackbox test"
git push origin main
```
