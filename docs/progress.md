# Pelacak Progres Pengembangan (Progress Tracker)
## Website e-CRM Usaha Bakpia Tradisional Bulek Magelang

* **Kelompok:** Summa Cumlaude (Kelas 12D — Sistem Informasi UMBY)
* **Database Utama:** `ecrm_bakpia_bulek` (MySQL / MariaDB)
* **Framework & Stack:** Laravel 11.x (PHP 8.2) + Tailwind CSS + TailAdmin Laravel (Tanpa Atributsi)
* **Desain UI/UX FigCraft:** `designs/ecrm_bakpia_bulek_magelang.figcraft` & `docs/design_spec.md`
* **Terakhir Diperbarui:** Paket pengumpulan Worksheet 6 lengkap — revisi fitur, 15 tes lulus, README, dump SQL, dan deliverable siap Word.

---

## Ringkasan Tabel Progres Implementasi (Format Acuan Worksheet 5 — Tabel D3)

> Tabel ini diselaraskan langsung dengan format **Tabel D3 Worksheet 5** untuk memudahkan pengisian laporan progres kelompok beserta pembagian PIC anggota tim.

| No | Fitur / Halaman | Strategi CRM | Target Rilis | Desain FigCraft | Implementasi Web | % | PIC Kelompok |
| :-: | :--- | :---: | :---: | :---: | :---: | :-: | :--- |
| 1 | Beranda (`Home`) — Profil bisnis, navigasi, produk unggulan, promo | Acquiring | Progres 1 (WS 5) | Selesai (`A1`, `A1-M`) | Selesai (`HomeController`) | 100% | Muhammad Farhan Tambunan & Latifa Arif Fatunisa |
| 2 | Produk / Katalog & Lokasi — Varian Kacang Hijau & Ubi Ungu, harga, stok, Maps | Acquiring | Progres 1 (WS 5) | Selesai (`A2`) | Selesai (`CatalogController`) | 100% | Muhammad Farhan Tambunan & Cinthia Klaricha Pebrin |
| 3 | Detail Produk + Keranjang & Pemesanan (*Cross-Selling* & *Up-Selling*) | Acquiring & Enhancing | Progres 1 (WS 5) | Selesai (`A3`) | Selesai (`CartController` & `CheckoutService`) | 100% | Kurnia Fadia Nasywa & Cinthia Klaricha Pebrin |
| 4 | Registrasi (+20 Poin Awal) & Login Multi-Role | Acquiring | Progres 1 (WS 5) | Selesai (`A4`) | Selesai (`AuthController` & `RoleMiddleware`) | 100% | Kurnia Fadia Nasywa |
| 5 | Profil & Riwayat Pelanggan — Akun, saldo poin, status member, riwayat & struk | Enhancing | Progres 1 (WS 5) | Selesai (`A5`) | Selesai (`MemberController`) | 100% | Cinthia Klaricha Pebrin & Latifa Arif Fatunisa |
| 6 | Testimoni / Review Pelanggan (+5 Poin pascatransaksi) | Retaining | Progres 2 (WS 6) | Selesai (`B6`) | Selesai (`MemberController` & Moderasi Admin) | 100% | Latifa Arif Fatunisa |
| 7 | Pengaduan / Tiket Layanan Pelanggan & Balasan Admin | Retaining | Progres 2 (WS 6) | Selesai (`B6`, `B7`) | Selesai (`MemberController` & `ComplaintTestimonialController`) | 100% | Latifa Arif Fatunisa & Kurnia Fadia Nasywa |
| 8 | Penukaran Loyalty Point & Voucher Mandiri (100 & 250 Poin) | Retaining | Progres 2 (WS 6) | Selesai (`B6`) | Selesai (`MemberController` & `CheckoutService`) | 100% | Cinthia Klaricha Pebrin |
| 9 | Dashboard Admin & Kasir POS (TailAdmin: Pesanan, Stok, Leads CSV, Promo) | Enhancing & Retaining | Progres 2 (WS 6) | Selesai (`B7`) | Selesai (6 Modul Panel Admin TailAdmin) | 100% | Kurnia Fadia Nasywa & Muhammad Farhan Tambunan |
| 10 | Dashboard Executive Owner & Laporan Analitik Periodik (TailAdmin) | Enhancing & Retaining | Progres 2 (WS 6) | Selesai (`B8`) | Selesai (`Owner\DashboardController` + Chart.js + CSV/PDF) | 100% | Kurnia Fadia Nasywa & Latifa Arif Fatunisa |

---

## BAGIAN A — FONDASI, DESAIN UI/UX & TARGET PROGRES 1 (WORKSHEET 5: *ACQUIRING & ENHANCING*)

### Tahap 1: Audit Environment, Setup MCP FigCraft & Dokumentasi Acuan (`SELESAI`)
- [x] Pemeriksaan versi PHP lokal (`PHP 8.2.12` XAMPP + seluruh ekstensi wajib Laravel aktif).
- [x] Pemeriksaan Composer (`v2.9.5`), Node.js (`v26.5.1`), npm (`v11.17.0` + perbaikan `ExecutionPolicy`), Git (`v2.53.0`).
- [x] Verifikasi layanan MySQL/MariaDB XAMPP aktif di port `3306` & pembuatan database `ecrm_bakpia_bulek`.
- [x] Integrasi MCP **ArtCraft FigCraft `v0.18.1`** (`figcraft-cli.exe mcp` dengan `--automation-read-root` & `--automation-write-root`) pada `mcp_config.json`.
- [x] Pembuatan dokumen `docs/PRD.md` (*Single Source of Truth* selaras WS 1–5).
- [x] Pembuatan dokumen `docs/project_rules.md` (aturan teknis PHP 8.2, Laravel 11, TailAdmin tanpa atributsi, bisnis, & rumus poin).
- [x] Pembuatan dokumen `docs/progress.md` (checklist pelacakan Tahap 1 s.d. Tahap 6).

### Tahap 2: Perancangan UI/UX Lengkap di FigCraft & Spesifikasi Desain (`SELESAI`)
- [x] Pembuatan Design System & `18` Design Tokens (`Bakpia Bulek Tokens`: `#8B4513`, `#A0522D`, `#FDF8F2`, `#2E7D32`, `#6A1B9A`, tier badges, TailAdmin tokens) pada **Page 1 (`DS-01`, Frame ID `2`)**.
- [x] Perancangan **Bagian A — 5 Layar Sisi Pelanggan (Target Progres 1 / WS 5)** pada **Page 2 (Page ID `118`)**:
  - [x] `A1` (ID `119`) & `A1-M` (ID `314`): **Halaman Beranda (Desktop 1440 & Mobile 402)** — Navbar, Hero CTA, 2 varian unggulan, banner promo +20 poin, testimoni, footer Dusun Karanggawang.
  - [x] `A2` (ID `361`): **Halaman Katalog Produk & Lokasi** — Filter varian, kartu produk boks isi 20 pcs + daya tahan + stok real-time, kartu grosir hajatan, embed Google Maps + jam buka + CTA WhatsApp Admin.
  - [x] `A3` (ID `543`): **Halaman Detail Produk + Keranjang & Checkout Pre-Order** — Komposisi, stepper boks, rekomendasi *Cross-Selling* hemat Rp3.000 & *Up-Selling* hajatan, input kode voucher poin, opsi Transfer/QRIS/Bayar di Toko.
  - [x] `A4` (ID `730`): **Halaman Registrasi (+20 Poin) & Login Multi-Role** (`pelanggan`, `admin`, `owner`).
  - [x] `A5` (ID `851`): **Halaman Dashboard Profil & Riwayat Pelanggan** — 4 KPI ringkasan, progres tier member, tabel riwayat transaksi + status pesanan, dan kartu preview Struk Digital.
- [x] Perancangan **Bagian B — Layar Retaining, Admin/POS & Executive Owner (Target Progres 2 / WS 6)** pada **Page 3 (Page ID `1042`)**:
  - [x] `B6` (ID `1043`): **Halaman Penukaran Poin (100 & 250 Poin), Testimoni Rating 1–5 (+5 Poin) & Pengaduan Tiket Keluhan**.
  - [x] `B7` (ID `1186`): **Dashboard Admin & Kasir POS Digital (Gaya TailAdmin Tanpa Atributsi)** — KPI harian, Kasir POS + popup *Cross-Selling*, Manajemen Produk & Stok Harian, Manajemen Leads (Impor CSV & Konversi Lead), Tiket Keluhan, dan Kampanye Promo.
  - [x] `B8` (ID `1385`): **Executive Dashboard Owner — Bulek (Gaya TailAdmin Tanpa Atributsi)** — KPI eksekutif, Grafik Batang Penjualan Harian/Bulanan, Donut/Pie Chart Kacang Hijau (58%) vs Ubi Ungu (42%), statistik akuisisi/retensi segmen CPM, evaluasi kampanye, & tombol Ekspor PDF/Excel.
- [x] Penyimpanan file native `designs/ecrm_bakpia_bulek_magelang.figcraft`, ekspor token JSON/CSS ke `designs/tokens/`, dan verifikasi visual seluruh render PNG di `designs/exports/`.
- [x] Dokumentasi lengkap spesifikasi antarmuka, komponen, warna hex, tipografi, alur layar, dan ID node FigCraft ke dalam `docs/design_spec.md`.

### Tahap 3: Ekstraksi Referensi AI Studio, Inisialisasi Proyek Laravel 11, Migrasi 9 Tabel Database & Seeder (`SELESAI`)
- [x] Ekstraksi 4 gambar produk dari arsip Google AI Studio (`src/assets/images/*.jpg`) ke `public/images/products/` dan rangkuman acuan porting Blade/Tailwind ke `docs/design_spec.md` (Bagian 8).
- [x] Inisialisasi proyek **Laravel 11.x** (`v11.57.2`, kompatibel penuh `PHP 8.2.12`) + konfigurasi `.env` (`APP_LOCALE=id`, `Asia/Jakarta`, MySQL `ecrm_bakpia_bulek`, `DB_COLLATION=utf8mb4_unicode_ci`).
- [x] Setup Tailwind CSS (`tailwind.config.js`) dengan token warna `docs/design_spec.md` + Alpine.js + `vite build`, serta layout dasar `resources/views/layouts/storefront.blade.php` & `resources/views/layouts/admin.blade.php` (TailAdmin bersih tanpa atributsi).
- [x] Pembuatan migrasi & Model Eloquent lengkap untuk **9 tabel relasional** (melampaui minimal 6 tabel WS 5):
  - [x] `users`, `products`, `leads`, `orders`, `order_items`, `point_transactions`, `testimonials`, `complaints`, `promos_campaigns`.
- [x] Pembuatan `App\Services\LoyaltyService` (aturan poin `+20` daftar, `+10/Rp10rb` transaksi, `+5` ulasan, tier `silver`/`gold`/`platinum`, masa berlaku 6 bulan).
- [x] Pembuatan `DatabaseSeeder` (Owner, Admin, 5 Pelanggan 3 segmen/tier, 4 Produk dengan foto asli, 20 Leads Jawa Tengah/DIY, sampel transaksi, poin, promo, testimoni, & keluhan) + verifikasi `php artisan migrate:fresh --seed` bebas error.
- [x] Pembuatan dokumentasi `docs/database_erd.md` (Tabel D2 Worksheet 5 & diagram ERD Mermaid).
- [x] **Implementasi Halaman 4 WS 5 — Registrasi (+20 Poin Otomatis) & Login Multi-Role** beserta Middleware RBAC (`role:pelanggan`, `role:admin`, `role:owner`).

### Tahap 4: Implementasi Fungsional Storefront & Dashboard Pelanggan — Target Inti Progres 1 WS 5 (`SELESAI`)
- [x] **Halaman 1 WS 5 — Beranda / Home (`A1` | *Acquiring*):** Hero banner CTA, produk unggulan dari database `products`, banner promo & bonus +20 poin, ulasan terverifikasi dari `testimonials`, info lokasi Dusun Karanggawang + tombol WhatsApp Admin, dan form **Lead Capture ("Minta Info / Pesan Hajatan")** tersimpan langsung ke tabel `leads`.
- [x] **Halaman 2 WS 5 — Katalog Produk & Lokasi (`A2` | *Acquiring*):** Filter varian (`Semua`, `Kacang Hijau`, `Ubi Ungu`, `Paket Oleh-Oleh & Hajatan`), pencarian produk, kartu produk boks 20 pcs dengan komposisi, daya tahan & stok *real-time*, kartu lokasi embed Google Maps + jam buka `07.30–20.00 WIB` + tombol WhatsApp Admin.
- [x] **Halaman 3 WS 5 — Detail Produk, Keranjang & Checkout Pre-Order (`A3` | *Acquiring & Enhancing*):**
  - [x] Halaman Detail Produk (`/produk/{slug}`), komposisi, pilih jumlah boks dengan validasi stok harian otomatis.
  - [x] Rekomendasi interaktif **Cross-Selling** (`>= 3 boks` Kacang Hijau -> tambah 1 boks Ubi Ungu hemat Rp3.000) & **Up-Selling** (`>= 15 boks` -> Paket Hantaran Premium 20 Boks gratis stiker ucapan).
  - [x] Input kode voucher poin / promo (`promos_campaigns` & `point_transactions`), diskon otomatis 10% paket hajatan (`> 10 boks`) member Gold/Platinum, pilihan metode bayar (`Transfer Bank`, `QRIS`, `Bayar di Toko`), transaksi atomik `DB::transaction()` (potong `stock_daily`, tambah poin kelipatan Rp10.000 = +10 poin ke `users` & `point_transactions`, evaluasi tier otomatis), serta halaman **Struk / Invoice Digital** cetak.
- [x] **Halaman 5 WS 5 — Dashboard Profil & Riwayat Pelanggan (`A5` | *Enhancing*):** 4 kartu KPI pelanggan (Total Pesanan, Saldo Poin + tanggal kedaluwarsa 6 bulan, Status Member + progress bar tier berikutnya, Jumlah Keluhan), form edit profil, mutasi poin, tabel riwayat pembelian + status, serta modal & halaman cetak **Struk Digital**.
- [x] Verifikasi end-to-end 5 halaman fungsional Progres 1 Worksheet 5 via `Progres1FlowTest` (5/5 passed, 72 assertions terhadap MySQL `ecrm_bakpia_bulek`) dan pengujian HTTP server lokal `http://127.0.0.1:8000`.

---

## BAGIAN B — TARGET PROGRES 2 (WORKSHEET 6: *RETAINING, ADMIN/OWNER & TESTING*)

### Tahap 5: Implementasi Modul Retaining Pelanggan, Panel Operasional Admin & Executive Owner (`SELESAI`)
- [x] **Modul Penukaran Poin Mandiri (`B6` | *Retaining*):** Katalog tukar `100 poin` (Voucher Rp5.000) & `250 poin` (Voucher Gratis 1 Boks), validasi masa berlaku 6 bulan & kecukupan saldo, terbit kode voucher unik (`VCR-5K-*` / `VCR-BOX-*`) siap pakai di Checkout, & log mutasi poin.
- [x] **Modul Testimoni & Rating Bintang (`B6` | *Retaining*):** Input rating `1–5 bintang` & komentar pada pesanan `selesai` + otomatis kreditkan **`+5 poin`** (maks. 1x per pesanan).
- [x] **Modul Pengaduan / Tiket Keluhan (`B6` | *Retaining*):** Form tiket keluhan pelanggan (`TKT-YYYYMMDD-XXX`, status awal `open`) & tampilan balasan resmi Admin.
- [x] **Dashboard Admin & Kasir POS Digital (`B7` — TailAdmin Tanpa Atributsi | *Enhancing & Retaining*):**
  - [x] Ringkasan 5 KPI operasional harian & status stok boks matang.
  - [x] **Modul Kasir POS Digital** toko fisik lengkap dengan popup rekomendasi *Cross-Selling* otomatis, pemilihan member, hitung kembalian + validasi pembayaran/stok kurang, potong stok otomatis, kredit poin langsung, & cetak struk digital.
  - [x] Verifikasi & update status pesanan *pre-order* online (`pending` -> `diproses` -> `siap_diambil` -> `selesai` / `dibatalkan`).
  - [x] Manajemen Produk (termasuk upload foto baru) & Update Cepat Kuota Stok Harian.
  - [x] Manajemen Leads & Pelanggan (filter segmen/tier, **Impor CSV Leads** `First Name, Last Name, Company, Email, Mobile, City`, **Konversi Lead jadi Pelanggan**, & tautan cepat Follow-Up WhatsApp).
  - [x] Manajemen Tiket Keluhan (balas keluhan & ubah status `selesai`), Moderasi Testimoni, serta Manajemen Kampanye Promo (metrik `Delivered / Opened / Clicked / Unopened`, simulasi kirim, & generator broadcast WhatsApp `wa.me`).
- [x] **Executive Dashboard Owner (`B8` — TailAdmin Tanpa Atributsi | *Enhancing & Retaining*):**
  - [x] 5 KPI Cards eksekutif *real-time* (Total Omzet, Total Boks Terjual, Pelanggan Baru, Repeat Order Rate, Rata-Rata Rating & Keluhan).
  - [x] Grafik interaktif Chart.js: Tren Penjualan Harian, Pie/Donut Chart perbandingan **Bakpia Kacang Hijau vs Bakpia Ubi Ungu**, dan Grafik Performa Kampanye.
  - [x] Filter periode tanggal (`7 Hari`, `30 Hari`, `Semua`, & rentang tanggal kustom) serta fitur **Ekspor Laporan (PDF/Cetak & Excel/CSV)**.
- [x] Verifikasi end-to-end Progres 1 & Progres 2 (`10 passed, 129 assertions` via `php artisan test`) dan `npm.cmd run build` bebas error.

### Tahap 6: Verifikasi Akhir (QA), Dokumentasi Black Box Testing & Bahan Worksheet 5/6 (`SELESAI`)
- [x] **Executive Dashboard Owner (`B8` — TailAdmin Tanpa Atributsi | *Enhancing & Retaining*):**
  - [x] 5 KPI Cards eksekutif *real-time* (Total Omzet, Total Boks Terjual, Pelanggan Baru, Repeat Order Rate, Skor Kepuasan & Penyelesaian Keluhan).
  - [x] Grafik Batang Penjualan Harian, Pie/Donut Chart perbandingan **Bakpia Kacang Hijau vs Bakpia Ubi Ungu**, dan Grafik Performa Kampanye.
  - [x] Filter periode tanggal (`7 Hari`, `30 Hari`, `Semua`, & rentang kustom) serta fitur **Ekspor Laporan (PDF/Cetak & Excel/CSV)**.
- [x] **Pengujian Black Box Testing & Finalisasi (100% Lulus):**
  - [x] Eksekusi pengujian fungsional skenario normal & alternatif (*edge cases*: stok kurang di Checkout & POS, pembayaran tunai kurang di POS, email/WA duplikat, saldo poin tidak cukup, penukaran voucher poin di Checkout, proteksi RBAC lintas role `guest`/`pelanggan`/`admin`/`owner`) — `11 passed (143 assertions)`.
  - [x] Pembuatan dokumentasi [docs/blackbox_testing.md](file:///d:/kuliah/Semester%205/CRM/WEB-CRM/docs/blackbox_testing.md).
  - [x] Pembaruan `.gitignore` dan `README.md` (panduan instalasi lokal, akun demo multi-role, & panduan Git commit 4 anggota kelompok untuk syarat Worksheet 5).
  - [x] Pembuatan dokumen bahan laporan [docs/bahan_worksheet_5.md](file:///d:/kuliah/Semester%205/CRM/WEB-CRM/docs/bahan_worksheet_5.md) (Tabel D1, Tabel D2, Tabel D3, urutan screenshot + narasi strategi CRM, & Tabel D5).
- [x] **Pemisahan Arsitektur Route, Layout & Autentikasi Publik vs Internal (Refactoring Produksi):**
  - [x] Pemisahan layout `resources/views/layouts/public.blade.php` (bebas menu Admin/Owner & role switcher) dan `resources/views/layouts/internal.blade.php` (TailAdmin bersih tanpa atributsi, menu sesuai role `admin`/`owner`, tombol *"Lihat Website Publik"* tab baru, & logout ke `/staff/login`).
  - [x] Pemisahan gerbang autentikasi pelanggan (`/login` & `/register` khusus `pelanggan`) vs gerbang internal staf/pemilik (`/staff/login` khusus `admin` & `owner`, tombol demo hanya aktif pada `APP_ENV=local`).
  - [x] Rute member terstruktur (`/member/dashboard`, `/member/poin`, `/member/testimoni`, `/member/pengaduan`) serta pengalihan tamu & proteksi RBAC ketat di `routes/web.php` dan `bootstrap/app.php` (`11 passed, 164 assertions`).

- Verified storefront UI, lead capture, and catalog views by Muhammad Farhan Tambunan.

### Revisi Prioritas Dosen — Worksheet 6 (SELESAI)
- [x] **Ulasan publik & member:** Tambah halaman `/ulasan` dengan daftar ulasan terverifikasi dan navigasi yang dapat diklik; alur rating 1–5, ulasan per pesanan selesai, moderasi, dan bonus +5 poin tetap dibatasi satu kali per pesanan.
- [x] **Akses pelanggan & staf:** Checkout, portal ulasan, pengaduan, poin, profil, dan riwayat menggunakan gerbang pelanggan; tamu diarahkan ke login dengan pesan yang jelas dan kembali ke halaman tujuan setelah login maupun pendaftaran. `/admin/*` khusus admin dan `/owner/*` khusus owner. Katalog, keranjang, lead capture, dan baca ulasan tetap publik.
- [x] **QRIS simulasi:** Tambah QRIS lokal tanpa API eksternal, NMID simulasi, nominal dinamis, timer, status pembayaran, tombol konfirmasi idempoten, kredit poin saat pembayaran QRIS terkonfirmasi, dan struk digital. Kasir POS menampilkan simulasi QRIS dan menyimpan status bayar.
- [x] **Dashboard Admin:** Tambah ringkasan total produk, pesanan, testimoni, dan produk terfavorit selain KPI operasional harian yang sudah tersedia.
- [x] Migrasi `payment_status`, `paid_at`, dan status tiket `open` berhasil diterapkan ke MySQL `ecrm_bakpia_bulek`; seeder tiket juga menetapkan status awal `open`.
- [x] Verifikasi akhir fitur setelah revisi: `php artisan test` — **15 passed (224 assertions)**; `npm.cmd run build` — berhasil.
- [x] **Bukti Worksheet 6:** `README.txt`, dump struktur dan data `database/ecrm_bakpia_bulek.sql`, serta bahan Word-ready `docs/deliverable_ws6.md` (D1–D5).
- [x] **Tiket layanan:** Migrasi status awal `open`, penyelarasan data lama dari `pending`, balasan Admin dan tampilan status pada Portal Member.
