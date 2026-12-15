# Bahan Pengisian Laporan Worksheet 5
## Website e-CRM Usaha Bakpia Tradisional Bulek Magelang

Dokumen ini merangkum seluruh komponen teknis dan bukti implementasi aktual untuk diisikan ke dalam **Lembar Kerja Worksheet 5** Kelompok **Summa Cumlaude (Kelas 12D — Sistem Informasi UMBY)**.

---

## 1. Tabel D1 — Lingkungan Pengembangan Aktual

| Komponen | Spesifikasi Aktual yang Digunakan | Keterangan |
| :--- | :--- | :--- |
| **Bahasa Pemrograman** | PHP `8.2.12` (XAMPP) & JavaScript (ES6+) | Kompatibel penuh dengan Laravel 11.x. |
| **Framework Web** | Laravel `11.57.2` + Blade Template Engine | Arsitektur MVC dengan `CheckoutService` & `LoyaltyService`. |
| **Styling & Interaktivitas** | Tailwind CSS `3.x` + Alpine.js `3.x` + Chart.js `4.4` | Storefront hangat khas Bakpia Bulek & Panel TailAdmin bersih tanpa atributsi. |
| **Build Tool** | Vite `5.4.21` + Node.js `v26.5.1` (`npm v11.17.0`) | Kompilasi aset CSS/JS ke `public/build/`. |
| **Basis Data** | MySQL / MariaDB `10.4.32` (Database: `ecrm_bakpia_bulek`) | Terhubung via Eloquent ORM & `DB::transaction()`. |
| **Web Server Lokal** | Apache (XAMPP) & Laravel Artisan Server (`http://127.0.0.1:8000`) | Pengujian lokal & verifikasi endpoint. |
| **Desain UI/UX & UML** | ArtCraft FigCraft `v0.18.1` (`designs/ecrm_bakpia_bulek_magelang.figcraft`) | 10 frame desain lengkap + Design System & Tokens. |
| **Version Control** | Git `v2.53.0` & GitHub Repository | Kolaborasi commit seluruh 4 anggota kelompok. |

---

## 2. Tabel D2 — Skema Basis Data Relasional (9 Tabel) & Referensi ERD

Aplikasi menggunakan **9 tabel relasional** pada database `ecrm_bakpia_bulek` (melampaui syarat minimal 6 tabel Worksheet 5). Referensi diagram ERD lengkap tersedia di [docs/database_erd.md](file:///d:/kuliah/Semester%205/CRM/WEB-CRM/docs/database_erd.md).

| No | Nama Tabel | Field Kunci & Kolom Utama | Relasi | Fungsi dalam e-CRM |
| :-: | :--- | :--- | :--- | :--- |
| 1 | `users` | `id` (PK), `name`, `email` (unique), `phone` (unique), `password`, `role`, `segment`, `level_member`, `points`, `points_expired_at`, `address` | 1:N ke `orders`, `point_transactions`, `testimonials`, `complaints` | Master data pelanggan, segmentasi CPM, level member, dan saldo poin. |
| 2 | `products` | `id` (PK), `name`, `slug` (unique), `variant`, `description`, `composition`, `pieces_per_box`, `shelf_life`, `price`, `stock_daily`, `image`, `is_featured`, `status` | 1:N ke `order_items` | Katalog produk bakpia isi 20 pcs & kontrol stok harian *real-time*. |
| 3 | `leads` | `id` (PK), `first_name`, `last_name`, `company`, `email`, `phone`, `city`, `interest_notes`, `status`, `converted_user_id` (FK) | N:1 ke `users` | Penyimpanan prospek dari Form Beranda & Impor CSV sebelum konversi jadi member. |
| 4 | `orders` | `id` (PK), `order_code` (unique), `user_id` (FK), `customer_name`, `customer_phone`, `order_type`, `order_date`, `pickup_date`, `payment_method`, `subtotal`, `discount_amount`, `total_amount`, `points_earned`, `promo_code`, `status`, `notes` | N:1 ke `users`; 1:N ke `order_items`, `point_transactions`; 1:1 ke `testimonials` | Pencatatan transaksi Pre-Order Online & Kasir POS toko. |
| 5 | `order_items` | `id` (PK), `order_id` (FK), `product_id` (FK), `quantity`, `unit_price`, `subtotal` | N:1 ke `orders`, `products` | Detail jumlah boks per varian untuk perhitungan *cross-selling* & analitik. |
| 6 | `point_transactions` | `id` (PK), `user_id` (FK), `order_id` (FK), `type`, `points`, `description`, `voucher_code`, `expires_at` | N:1 ke `users`, `orders` | Log mutasi poin (`+20` daftar, `+10/Rp10rb` belanja, `+5` ulasan, `-100/-250` tukar) & kode voucher aktif. |
| 7 | `testimonials` | `id` (PK), `user_id` (FK), `order_id` (FK, unique), `rating`, `comment`, `is_approved` | N:1 ke `users`; 1:1 ke `orders` | Ulasan terverifikasi pelanggan (`+5 poin`) & moderasi publik. |
| 8 | `complaints` | `id` (PK), `ticket_code` (unique), `user_id` (FK), `category`, `title`, `message`, `status`, `admin_response`, `responded_by` (FK), `responded_at` | N:1 ke `users` | Sistem tiket keluhan pelanggan dan tindak lanjut resmi Admin. |
| 9 | `promos_campaigns` | `id` (PK), `title`, `code` (unique), `type`, `target_segment`, `discount_type`, `discount_value`, `min_boxes`, `valid_from`, `valid_until`, `status`, `delivered_count`, `opened_count`, `clicked_count` | Entitas Kampanye & Promo | Manajemen kode promo, *bundling*, dan pelacakan metrik kampanye. |

---

## 3. Tabel D3 — Progres Implementasi & Pembagian PIC Anggota Kelompok

| No | Fitur / Halaman | Strategi CRM | Target | Status Implementasi | % | PIC Kelompok |
| :-: | :--- | :---: | :---: | :--- | :-: | :--- |
| 1 | Beranda (`Home`) & Form Lead Capture | *Acquiring* | Progres 1 (WS 5) | Selesai (`HomeController`) | 100% | Muhammad Farhan Tambunan & Latifa Arif Fatunisa |
| 2 | Katalog Produk & Lokasi Outlet Maps | *Acquiring* | Progres 1 (WS 5) | Selesai (`CatalogController`) | 100% | Muhammad Farhan Tambunan & Cinthia Klaricha Pebrin |
| 3 | Detail Produk, Keranjang, Cross-Selling & Checkout | *Acquiring & Enhancing* | Progres 1 (WS 5) | Selesai (`CartController`, `CheckoutService`) | 100% | Kurnia Fadia Nasywa & Cinthia Klaricha Pebrin |
| 4 | Registrasi (+20 Poin) & Login Multi-Role (RBAC) | *Acquiring* | Progres 1 (WS 5) | Selesai (`AuthController`, `RoleMiddleware`) | 100% | Kurnia Fadia Nasywa |
| 5 | Portal Member: Profil, Riwayat & Struk Digital | *Enhancing* | Progres 1 (WS 5) | Selesai (`MemberController`) | 100% | Cinthia Klaricha Pebrin & Latifa Arif Fatunisa |
| 6 | Testimoni / Review (+5 Poin) | *Retaining* | Progres 2 (WS 6) | Selesai (`MemberController` & Moderasi Admin) | 100% | Latifa Arif Fatunisa |
| 7 | Pengaduan / Tiket Layanan & Balasan Admin | *Retaining* | Progres 2 (WS 6) | Selesai (`MemberController`, `ComplaintTestimonialController`) | 100% | Latifa Arif Fatunisa & Kurnia Fadia Nasywa |
| 8 | Penukaran Loyalty Point (100 & 250 Poin) | *Retaining* | Progres 2 (WS 6) | Selesai (`MemberController`, `CheckoutService`) | 100% | Cinthia Klaricha Pebrin |
| 9 | Panel Admin: POS Kasir, Pesanan, Produk, Leads CSV & Kampanye | *Enhancing & Retaining* | Progres 2 (WS 6) | Selesai (6 Modul Panel Admin TailAdmin) | 100% | Kurnia Fadia Nasywa & Muhammad Farhan Tambunan |
| 10 | Executive Dashboard Owner (KPI, Grafik & Ekspor CSV/PDF) | *Enhancing & Retaining* | Progres 2 (WS 6) | Selesai (`Owner\DashboardController`) | 100% | Kurnia Fadia Nasywa & Latifa Arif Fatunisa |

---

## 4. Urutan Screenshot Halaman & Narasi Keterkaitan Strategi CRM

Ambil screenshot dari `http://127.0.0.1:8000` dengan urutan berikut untuk dilampirkan di laporan:

1. **Screenshot 1 — Halaman Beranda (`/`)**
   - *Caption:* Tampilan Beranda Storefront Usaha Bakpia Tradisional Bulek Magelang beserta Hero Banner, highlight produk unggulan dari MySQL, banner bonus `+20 poin`, testimoni, dan form *Lead Capture*.
   - *Strategi CRM (**Acquiring**):* Menjadi gerbang akuisisi pelanggan baru 24/7 yang menjawab ketiadaan informasi resmi produk/harga dan menangkap data calon pembeli hajatan/wisatawan langsung ke tabel `leads`.
2. **Screenshot 2 — Halaman Katalog Produk & Lokasi (`/katalog`)**
   - *Caption:* Katalog Digital dengan filter varian, indikator stok harian *real-time*, komposisi, daya tahan, serta kartu lokasi Dusun Karanggawang dengan embed Google Maps dan tombol WhatsApp Admin.
   - *Strategi CRM (**Acquiring**):* Memudahkan wisatawan dan pembeli grosir memeriksa ketersediaan stok harian dan rute lokasi secara mandiri sebelum berkunjung atau melakukan *pre-order*.
3. **Screenshot 3 — Keranjang, Rekomendasi Cross-Selling & Checkout (`/keranjang`)**
   - *Caption:* Halaman Keranjang menampilkan validasi stok otomatis, kotak rekomendasi *Cross-Selling* 1-klik (beli `>= 3` Kacang Hijau -> tambah Ubi Ungu hemat Rp3.000), input kode promo/voucher, dan rincian perolehan poin.
   - *Strategi CRM (**Acquiring & Enhancing**):* Meningkatkan nilai rata-rata transaksi (*Average Order Value*) melalui penawaran *cross-selling* dan *up-selling* otomatis sekaligus mencegah selisih stok.
4. **Screenshot 4 — Struk Digital Resmi (`/pesanan/{orderCode}/struk`)**
   - *Caption:* Bukti Struk Digital resmi berkode unik (`BBM-*`) yang menampilkan rincian boks, potongan diskon, dan poin loyalitas yang berhasil dikreditkan.
   - *Strategi CRM (**Enhancing**):* Menggantikan nota kertas manual menjadi bukti transaksi digital yang transparan dan siap cetak.
5. **Screenshot 5 — Registrasi (+20 Poin) & Login Multi-Role (`/register` & `/login`)**
   - *Caption:* Halaman autentikasi terpadu dengan insentif `+20 poin` pendaftaran member baru dan panel login multi-role (`pelanggan`, `admin`, `owner`).
   - *Strategi CRM (**Acquiring**):* Mendorong konversi pengunjung anonim menjadi member terdata dengan insentif poin awal dan pengamanan RBAC.
6. **Screenshot 6 — Portal Member: Profil, Riwayat, Tukar Poin, Testimoni & Keluhan (`/member`)**
   - *Caption:* Dashboard Pelanggan menampilkan 4 kartu KPI, progress bar tier (`Silver`/`Gold`/`Platinum`), riwayat pesanan dengan modal Struk Digital, katalog tukar poin (`100` & `250` poin), form ulasan (`+5 poin`), dan tiket keluhan.
   - *Strategi CRM (**Enhancing & Retaining**):* Membangun ikatan loyalitas jangka panjang melalui *reward* mandiri, apresiasi umpan balik, dan transparansi penyelesaian keluhan.
7. **Screenshot 7 — Panel Admin & Kasir POS Digital (`/admin/dashboard` & `/admin/pelanggan`)**
   - *Caption:* Panel Admin bergaya TailAdmin (tanpa atributsi) menampilkan Kasir POS dengan prompt *Cross-Selling*, manajemen pesanan *pre-order*, manajemen stok, Impor CSV Leads, dan konversi Lead menjadi Pelanggan.
   - *Strategi CRM (**Enhancing & Retaining**):* Menyatukan transaksi toko fisik dan online dalam *Single Source of Truth* MySQL.
8. **Screenshot 8 — Executive Dashboard Owner (`/owner/dashboard`)**
   - *Caption:* Dashboard Executive Owner (Bulek) dengan 5 KPI *real-time*, grafik tren omzet, Donut Chart perbandingan Kacang Hijau vs Ubi Ungu, performa kampanye, dan tombol Ekspor Excel/CSV & PDF.
   - *Strategi CRM (**Enhancing & Retaining**):* Mendukung pengambilan keputusan kapasitas produksi dapur harian dan evaluasi efektivitas kampanye promosi secara akurat.

---

## 5. Tabel D5 — Kendala Teknis Nyata & Solusi

| No | Kendala Teknis yang Dihadapi | Dampak | Solusi yang Diterapkan |
| :-: | :--- | :--- | :--- |
| 1 | **Ketidakcocokan Versi PHP Lokal (`PHP 8.2.12`) dengan Laravel 12+ & `npm.ps1` ExecutionPolicy** | Instalasi Laravel terbaru gagal karena mensyaratkan PHP 8.3+, dan pemanggilan `npm` di PowerShell terblokir kebijakan eksekusi skrip. | Mengunci versi proyek pada **Laravel 11.x** (`"php": "^8.2"`) yang kompatibel penuh dengan PHP 8.2.12 XAMPP, serta menggunakan `npm.cmd run build` saat mengompilasi aset Vite di Windows PowerShell. |
| 2 | **Sinkronisasi Aturan Poin Lama (UTS) vs Aturan Terbaru (WS 3 & WS 4) serta Risiko Selisih Stok saat Checkout/POS Bersamaan** | Perbedaan rumus poin dan potensi *race condition* ketika dua transaksi (Web & POS) memotong `stock_daily` produk yang sama secara bersamaan. | Menetapkan standar tunggal pada `App\Services\LoyaltyService` (`+20` daftar, `+10/Rp10rb` belanja, `+5` ulasan) dan membungkus seluruh proses checkout/POS/tukar poin dengan `DB::transaction()` serta `lockForUpdate()` pada baris `products` dan `users`. |
| 3 | **Integrasi Peta Lokasi & Grafik Analitik agar Tetap Andal pada Lingkungan Offline/Lokal** | Ketergantungan penuh pada layanan eksternal berisiko gagal muat saat presentasi atau pengujian di jaringan kampus yang lambat. | Menyediakan alamat lengkap, tautan eksternal Google Maps, serta *embed* peta Dusun Karanggawang pada halaman katalog, dan menggunakan aset produksi lokal (`public/build/`) hasil kompilasi Vite untuk seluruh tampilan Blade. |
