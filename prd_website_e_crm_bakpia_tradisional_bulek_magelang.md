# Product Requirements Document (PRD)
## Sistem e-CRM Berbasis Website — Usaha Bakpia Tradisional Bulek Magelang

| Informasi Dokumen | Detail |
| :--- | :--- |
| **Nama Produk** | Website e-CRM Usaha Bakpia Tradisional Bulek Magelang |
| **Versi Dokumen** | v1.0 (Baseline Implementasi Worksheet 5 & 6) |
| **Tanggal** | Desember 2026 |
| **Kelompok / Tim** | Summa Cumlaude (Kelas 12D — Sistem Informasi UMBY) |
| **Anggota Tim** | 1. Kurnia Fadia Nasywa (`241210002`) — Project Leader / Representative Owner<br>2. Cinthia Klaricha Pebrin (`241210003`) — Marketer / Lead Specialist<br>3. Farhan Tambunan (`241210038`) — Desainer Grafis (UI/UX & UML)<br>4. Latifa Arif Fatunisa (`241210054`) — Content Writer & Analyst |
| **Dosen Pengampu** | Dr. Ir. Putri Taqwa Prasetyaningrum, S.T., M.T., MCE., MCF |
| **Dokumen Acuan** | Worksheet 1–4, Assessment 1, Laporan UTS CRM, dan Panduan Worksheet 5 |

---

## 1. Ringkasan & Latar Belakang

### 1.1 Ringkasan Produk
**Website e-CRM Bakpia Tradisional Bulek Magelang** adalah aplikasi web terintegrasi yang dirancang untuk mendigitalisasi pengelolaan hubungan pelanggan, katalog produk, pemesanan (*pre-order* & POS kasir), program loyalitas (*loyalty point*), serta analitik bisnis pada UMKM kuliner **Usaha Bakpia Tradisional Bulek** (berdiri sejak 2018 di Dusun Karanggawang, Magelang, Jawa Tengah). Produk utama yang dipasarkan adalah **Bakpia Rasa Kacang Hijau** dan **Bakpia Rasa Ubi Ungu** (kemasan boks isi 20 pcs).

### 1.2 Masalah (*Pain Points*) yang Ingin Diselesaikan
Berdasarkan hasil observasi lapangan, wawancara pemilik/staf, dan analisis *Diagram Fishbone*, ditemukan tiga akar masalah paling kritis:
1. **Ketiadaan Platform e-CRM & Database Terpusat (*Single Source of Truth*):** Data kontak pembeli dan riwayat pesanan grosir/hajatan tercecer di buku rekap kertas sehingga tidak dapat dimanfaatkan untuk pemasaran lanjutan.
2. **Operasional Transaksi & Pemesanan Masih Manual:** Pencatatan penjualan dan *pre-order* menggunakan nota kertas memicu *mismatch* stok boks matang di etalase dengan kasir, keterlambatan info ke dapur produksi, serta tingginya risiko *human error*.
3. **Belum Adanya Program Loyalitas & Promosi Terstruktur:** Promosi masih pasif (*word-of-mouth* dan status WhatsApp pribadi), keluhan pelanggan tidak terdokumentasi, dan tidak ada insentif *repeat order* maupun strategi *cross-selling* antarvarian rasa.

### 1.3 Konteks Bisnis & Strategi e-CRM
Sistem ini dibangun di atas tiga pilar strategi CRM:
* **Acquiring (Akuisisi):** Menarik pelanggan baru melalui Landing Page, Katalog Digital Interaktif 24/7, integrasi peta lokasi, serta *Lead Capture* / Registrasi Akun dengan bonus poin awal.
* **Enhancing (Pengembangan Nilai):** Meningkatkan nilai transaksi (*basket size*) melalui Database Master Terpusat, POS Kasir terintegrasi stok, dan rekomendasi otomatis *Cross-Selling* / *Up-Selling*.
* **Retaining (Retensi):** Mempertahankan pelanggan jangka panjang melalui Program Loyalitas berjenjang (*Silver, Gold, Platinum*), Manajemen Pengaduan & Testimoni, serta Kampanye Promo personal.

---

## 2. Tujuan & Metrik Sukses

| Pilar / Area | Tujuan Bisnis | Metrik Sukses (KPI) | Target |
| :--- | :--- | :--- | :--- |
| **Acquiring** | Mempermudah calon pelanggan menemukan produk & mendaftar secara mandiri. | Jumlah *leads* / akun pelanggan terdaftar baru per bulan. | $\ge 50$ akun baru / bulan (awal minimal 20 *leads* aktif). |
| **Acquiring** | Mengurangi pertanyaan berulang soal harga & stok via WhatsApp manual. | Penurunan waktu respon informasi katalog & pemesanan. | Akses katalog *real-time* 24/7 (waktu muat $< 3$ detik). |
| **Enhancing** | Meningkatkan nilai transaksi melalui *cross-selling* & *up-selling*. | *Average Order Value* (AOV) & tingkat adopsi paket *bundling*. | $\ge 20\%$ transaksi mengambil rekomendasi *bundling* Kacang Hijau + Ubi Ungu. |
| **Enhancing** | Menghilangkan selisih (*mismatch*) stok boks matang vs catatan kasir. | Akurasi sinkronisasi stok antara POS/Web dan dapur. | $100\%$ transaksi otomatis memotong stok di database. |
| **Retaining** | Meningkatkan pembelian berulang (*repeat order*) pelanggan setia. | *Repeat Order Rate* & tingkat penukaran *loyalty point*. | $\ge 30\%$ pelanggan melakukan transaksi ulang dalam 60 hari. |
| **Retaining** | Mendokumentasikan & menyelesaikan keluhan secara cepat. | Waktu penyelesaian tiket pengaduan (*Resolution Time*). | $100\%$ keluhan tercatat dengan status jelas, ditanggapi $\le 24$ jam. |

---

## 3. Target Pengguna (Persona)

### 3.1 Pengguna Eksternal (Pelanggan — Berdasarkan Segmentasi & Portofolio CPM)
1. **Pelanggan Grosir / Pemesan Hajatan (Kontribusi $\pm 50\%$ — Strategi: *Protect*)**
   * **Profil:** Panitia pernikahan, arisan, khitanan, atau instansi yang memesan $> 10$ boks secara *pre-order*.
   * **Skenario:** Membuka website untuk mengecek harga grosir, memastikan jadwal produksi, melakukan *pre-order* online, serta menikmati diskon khusus *Platinum Member*.
2. **Wisatawan / Pembeli Oleh-Oleh (Kontribusi $\pm 35\%$ — Strategi: *Enhance*)**
   * **Profil:** Wisatawan domestik ke Magelang/DIY yang membeli $2\text{--}5$ boks oleh-oleh.
   * **Skenario:** Mencari oleh-oleh khas Magelang via browser HP, mengecek lokasi Google Maps & varian rasa, lalu memesan paket *bundling* Kacang Hijau + Ubi Ungu.
3. **Pelanggan Retail Lokal / Konsumsi Harian (Kontribusi $\pm 15\%$ — Strategi: *Start & Win Back*)**
   * **Profil:** Masyarakat sekitar Magelang yang membeli $1\text{--}2$ boks rutin untuk keluarga.
   * **Skenario:** Mendaftar akun untuk mendapatkan bonus 20 poin awal, mengumpulkan poin dari setiap pembelian, dan menukarkannya dengan voucher diskon/boks gratis.

### 3.2 Pengguna Internal
4. **Admin / Kasir / Marketer**
   * **Profil:** Staf operasional toko dan pemasaran digital Bakpia Bulek.
   * **Skenario:** Memverifikasi *pre-order* online, mencatat transaksi toko langsung via POS, memperbarui stok boks harian, menanggapi tiket pengaduan, dan mengelola promo/kampanye.
5. **Owner (Pemilik Usaha / Bulek)**
   * **Profil:** Pemilik usaha dan pengambil keputusan strategis.
   * **Skenario:** Memantau *Dashboard Executive* secara *real-time* (omzet, varian terlaris, pertumbuhan pelanggan, status keluhan) dan mengunduh laporan periodik.

---

## 4. User Stories & Acceptance Criteria

### 4.1 Aktor: Pelanggan
* **US-01 (Registrasi & Login — *Acquiring*):**
  * *Story:* Sebagai **Pelanggan**, saya ingin mendaftar akun baru dan login ke website, agar data saya tersimpan, mendapatkan bonus 20 poin awal, dan bisa memantau pesanan saya.
  * *Acceptance Criteria:*
    * Form registrasi memvalidasi Nama, Email (unik), No. WhatsApp, dan Password (min. 6 karakter).
    * Password tersimpan dalam bentuk terenkripsi (*hashed*).
    * Akun baru otomatis mendapatkan status `Silver` dan saldo `20 poin`.
    * Login berhasil mengarahkan pelanggan ke Dashboard Pelanggan; login gagal menampilkan pesan error yang jelas.
* **US-02 (Katalog Produk & Lokasi — *Acquiring*):**
  * *Story:* Sebagai **Pelanggan**, saya ingin melihat katalog Bakpia Kacang Hijau & Ubi Ungu beserta harga, stok harian, dan peta lokasi tanpa harus login, agar saya bisa memutuskan pembelian dengan cepat.
  * *Acceptance Criteria:*
    * Menampilkan foto produk, nama varian, harga per boks (isi 20 pcs), deskripsi/komposisi, dan jumlah stok tersedia.
    * Menampilkan alamat Dusun Karanggawang, Magelang, jam operasional, dan sematan Google Maps.
* **US-03 (Pemesanan / Pre-Order & Cross-Selling — *Acquiring & Enhancing*):**
  * *Story:* Sebagai **Pelanggan**, saya ingin memesan bakpia melalui keranjang/checkout online dan melihat penawaran *bundling*, agar saya mendapatkan harga terbaik dan bukti pesanan digital.
  * *Acceptance Criteria:*
    * Sistem menolak jika jumlah boks melebihi stok harian tersedia.
    * Jika memesan $\ge 3$ boks Kacang Hijau, sistem menampilkan rekomendasi *cross-selling* "Tambah 1 Boks Ubi Ungu diskon Rp3.000".
    * Pelanggan dapat memasukkan kode voucher poin loyalitas (jika punya).
    * Setelah konfirmasi, stok otomatis berkurang, struk/kode pesanan unik terbit, dan poin loyalitas bertambah (kelipatan Rp10.000 = +10 poin).
* **US-04 (Profil, Riwayat Transaksi & Loyalty Point — *Enhancing & Retaining*):**
  * *Story:* Sebagai **Pelanggan**, saya ingin melihat riwayat pesanan, status pesanan, level member, dan menukarkan poin loyalitas, agar saya bisa melacak transaksi dan mendapatkan *reward*.
  * *Acceptance Criteria:*
    * Menampilkan daftar riwayat pesanan beserta status (`pending`, `diproses`, `selesai`, `dibatalkan`).
    * Menampilkan saldo poin aktif, masa berlaku, dan level member (`Silver`/`Gold`/`Platinum`).
    * Pelanggan dapat menukar 100 poin (voucher Rp5.000) atau 250 poin (gratis 1 boks) jika saldo mencukupi.
* **US-05 (Testimoni & Pengaduan — *Retaining*):**
  * *Story:* Sebagai **Pelanggan**, saya ingin memberikan ulasan/rating bintang serta mengirim pengaduan jika ada kendala, agar suara saya didengar dan ditindaklanjuti.
  * *Acceptance Criteria:*
    * Form testimoni menerima rating 1–5 bintang dan komentar, serta menambah `+5 poin` setelah transaksi selesai.
    * Form pengaduan mencatat kategori keluhan & pesan, membuat tiket dengan status `open`, dan menampilkan tanggapan Admin saat sudah dijawab.

### 4.2 Aktor: Admin / Kasir / Marketer
* **US-06 (Kelola Pelanggan & Leads — *Acquiring & Enhancing*):**
  * *Story:* Sebagai **Admin**, saya ingin melihat, menambah, mengubah, dan memfilter data pelanggan/leads berdasarkan level member atau segmen, agar saya bisa melakukan *follow-up* yang tepat sasaran.
  * *Acceptance Criteria:*
    * Tabel CRUD data pelanggan/leads berfungsi penuh dengan fitur pencarian & filter segmen.
    * Validasi mencegah duplikasi email/nomor WhatsApp.
* **US-07 (Kelola Produk, Stok & Transaksi — *Enhancing*):**
  * *Story:* Sebagai **Admin/Kasir**, saya ingin memperbarui stok boks harian, memverifikasi pesanan online, dan mencatat penjualan kasir, agar stok selalu akurat.
  * *Acceptance Criteria:*
    * Admin dapat menambah/edit produk, harga, foto, dan stok harian.
    * Admin dapat mengubah status pesanan online dan mencetak/melihat struk digital.
* **US-08 (Kelola Promo, Keluhan & Kampanye — *Retaining*):**
  * *Story:* Sebagai **Admin**, saya ingin menanggapi tiket pengaduan pelanggan dan membuat kode promo/kampanye, agar kepuasan pelanggan terjaga.
  * *Acceptance Criteria:*
    * Admin dapat mengisi balasan pada tiket pengaduan dan mengubah status menjadi `resolved`/`selesai`.
    * Admin dapat membuat/mengedit kode promo dengan batas waktu berlaku dan target level member.

### 4.3 Aktor: Owner (Bulek)
* **US-09 (Dashboard Executive & Laporan — *Enhancing & Retaining*):**
  * *Story:* Sebagai **Owner**, saya ingin memantau ringkasan omzet, varian terlaris, jumlah pelanggan baru, dan laporan periodik, agar saya dapat mengambil keputusan kapasitas produksi dengan tepat.
  * *Acceptance Criteria:*
    * Dashboard menampilkan KPI cards (Total Omzet, Total Pesanan, Total Pelanggan, Tiket Keluhan) dan grafik perbandingan penjualan Kacang Hijau vs Ubi Ungu.
    * Laporan dapat difilter berdasarkan rentang tanggal (harian/mingguan/bulanan).

---

## 5. Ruang Lingkup (Scope)

### 5.1 In-Scope — Rilis 1 (Target Worksheet 5: *Acquiring & Enhancing*)
1. Setup lingkungan pengembangan, repositori Git (min. 5 *commit* dari anggota berbeda), dan basis data relasional (min. 6 tabel).
2. **Halaman Beranda (Home):** Profil singkat Bakpia Bulek, *hero banner*, navigasi utama, daftar produk unggulan, dan info promo.
3. **Halaman Produk / Katalog:** Daftar varian (Kacang Hijau & Ubi Ungu), harga, foto, status stok, dan peta lokasi toko.
4. **Detail Produk + Keranjang / Pemesanan:** Pilih jumlah boks, validasi stok, rekomendasi *cross-selling*, dan checkout pesanan ke database.
5. **Registrasi & Login Pelanggan:** Autentikasi *role-based* (`pelanggan`, `admin`, `owner`) + bonus 20 poin saat registrasi.
6. **Profil & Riwayat Pelanggan:** Data akun, saldo poin, status member, daftar riwayat transaksi, dan status pesanan.

### 5.2 In-Scope — Rilis 2 (Target Worksheet 6: *Retaining, Admin & Testing*)
1. **Modul Testimoni / Review:** Input rating bintang & ulasan pascatransaksi (+5 poin).
2. **Modul Pengaduan / Contact:** Sistem tiket keluhan pelanggan dan halaman tanggapan Admin.
3. **Modul Loyalty Point & Penukaran Voucher:** Klaim voucher diskon/boks gratis secara mandiri.
4. **Dashboard Admin & Owner:** Manajemen pelanggan/leads, manajemen produk/stok, manajemen promo/kampanye, dan grafik analitik Owner.
5. **Pengujian Black Box Testing:** Uji skenario normal & alternatif untuk seluruh fitur.

### 5.3 Out-of-Scope (Di Luar Rilis Saat Ini)
* Integrasi *payment gateway* otomatis pihak ketiga (Midtrans/Xendit) — pembayaran menggunakan simulasi Transfer/QRIS/Bayar di Toko dengan verifikasi manual Admin.
* Integrasi API ongkos kirim ekspedisi otomatis (RajaOngkir/JNE) — fokus pada *pickup* di toko atau kesepakatan pengiriman lokal via WhatsApp.
* Aplikasi mobile native (Android/iOS) — sistem dibangun sebagai *Responsive Web App*.

---

## 6. Kebutuhan Fungsional & Aturan Bisnis

### 6.1 Aturan Bisnis Program Loyalitas (Standar Terpadu WS 3 & WS 4)
* **Perolehan Poin:**
  * Registrasi akun baru pertama kali: **`+20 poin`**.
  * Transaksi selesai (kelipatan Rp10.000): **`+10 poin`** (berlaku pembulatan ke bawah, misal Rp35.000 = +30 poin).
  * Pengisian ulasan & rating setelah transaksi selesai: **`+5 poin`** per transaksi.
* **Tingkatan Member (*Membership Tier*):**
  * **Silver Member:** Akumulasi `0 – 299 poin` (otomatis saat mendaftar).
  * **Gold Member:** Akumulasi `300 – 799 poin` atau minimal `5 kali transaksi`.
  * **Platinum Member:** Akumulasi `>= 800 poin` atau total pembelian `>= 30 boks` (prioritas kuota produksi + diskon 10% paket hajatan $> 10$ boks).
* **Penukaran Poin (*Reward*):**
  * `100 poin` = Voucher potongan harga **Rp5.000**.
  * `250 poin` = Voucher **Gratis 1 Boks** Bakpia (Kacang Hijau atau Ubi Ungu).
* **Masa Berlaku Poin:** Berlaku **6 bulan (180 hari)** sejak transaksi terakhir; diperpanjang otomatis jika ada minimal 1 transaksi baru sebelum kedaluwarsa.

### 6.2 Aturan Bisnis Cross-Selling & Up-Selling
* **Pemicu Cross-Selling:** Jika keranjang berisi $\ge 3$ boks **Bakpia Kacang Hijau** dan belum ada **Bakpia Ubi Ungu**, sistem menampilkan banner/notifikasi: *"Tambah 1 Boks Bakpia Ubi Ungu dengan potongan harga Rp3.000!"*.
* **Pemicu Up-Selling (Grosir):** Jika jumlah pesanan $\ge 15$ boks, sistem menawarkan *upgrade* ke **Paket Hantaran Premium 20 Boks** (gratis stiker ucapan acara).

### 6.3 Edge Cases & Aturan Validasi Data
| Kasus / Kondisi Ekstrem (*Edge Case*) | Perilaku Sistem yang Diharapkan |
| :--- | :--- |
| **Stok tidak mencukupi saat checkout** | Sistem menolak transaksi, menampilkan pesan *"Stok boks tidak mencukupi (tersisa X boks)"*, dan mengarahkan pelanggan menyesuaikan jumlah atau menghubungi Admin untuk jadwal produksi berikutnya. |
| **Email / No. WA sudah terdaftar** | Sistem menolak registrasi/tambah pelanggan baru dengan pesan *"Email atau Nomor WhatsApp sudah terdaftar"*. |
| **Saldo poin kurang saat tukar reward** | Tombol penukaran dinonaktifkan atau menampilkan peringatan *"Saldo poin Anda belum mencukupi"*. |
| **Kolom wajib kosong / format salah** | Validasi sisi *client* dan *server* menahan pengiriman form dan menyorot kolom terkait tanpa menghapus isian lain yang sudah benar. |
| **Akses halaman Admin oleh Pelanggan** | *Middleware* autentikasi menolak akses (*HTTP 403 / Redirect* ke Beranda). |

---

## 7. Rancangan Basis Data & Arsitektur Teknis (Acuan Worksheet 5)

### 7.1 Rekomendasi Lingkungan Pengembangan (*Tech Stack*)
* **Bahasa Pemrograman & Framework:** PHP (Laravel) atau JavaScript (Node.js/Express) + HTML5, CSS3 (Tailwind CSS / Bootstrap 5).
* **Database:** MySQL / MariaDB.
* **Web Server Lokal:** Laragon / XAMPP / Apache.
* **Versi Kontrol:** Git & GitHub / GitLab.
* **Tools Desain & UML:** Figcraft, Draw.io / Lucidchart.

### 7.2 Skema Basis Data Relasional (Minimal 6–8 Tabel)

| No | Nama Tabel | Field Utama | Relasi |
| :-: | :--- | :--- | :--- |
| 1 | `users` | `id` (PK), `name`, `email` (unique), `phone`, `password`, `role` (`pelanggan`/`admin`/`owner`), `segment`, `level_member` (`Silver`/`Gold`/`Platinum`), `points`, `points_expired_at`, `created_at` | `1–n` ke `orders`, `testimonials`, `complaints`, `point_histories` |
| 2 | `products` | `id` (PK), `name`, `variant`, `description`, `price`, `box_content` (20 pcs), `stock`, `photo`, `is_active` | `1–n` ke `order_items` |
| 3 | `orders` | `id` (PK), `order_code` (unique), `user_id` (FK), `promo_id` (FK, nullable), `subtotal`, `discount`, `total_price`, `payment_method`, `pickup_date`, `notes`, `status` (`pending`/`diproses`/`selesai`/`dibatalkan`), `created_at` | `n–1` ke `users`, `promos`; `1–n` ke `order_items` |
| 4 | `order_items` | `id` (PK), `order_id` (FK), `product_id` (FK), `quantity`, `unit_price`, `subtotal` | `n–1` ke `orders`, `products` |
| 5 | `testimonials` | `id` (PK), `user_id` (FK), `order_id` (FK), `rating` (1–5), `comment`, `created_at` | `n–1` ke `users`, `orders` |
| 6 | `complaints` | `id` (PK), `ticket_code`, `user_id` (FK), `category`, `message`, `status` (`open`/`in_progress`/`resolved`), `admin_response`, `responded_at`, `created_at` | `n–1` ke `users` |
| 7 | `promos` | `id` (PK), `code` (unique), `title`, `discount_type` (`nominal`/`percent`), `discount_value`, `min_order`, `target_level`, `valid_until`, `is_active` | `1–n` ke `orders` |
| 8 | `point_histories` | `id` (PK), `user_id` (FK), `order_id` (FK, nullable), `type` (`earn`/`redeem`), `points`, `description`, `created_at` | `n–1` ke `users` |

---

## 8. Desain & Alur Pengguna (UX Flow)

### 8.1 Struktur Navigasi (*Sitemap*)
* **Publik / Pelanggan:** Beranda (`Home`) $\rightarrow$ Katalog Produk (`Products`) $\rightarrow$ Detail & Keranjang (`Cart/Checkout`) $\rightarrow$ Registrasi/Login $\rightarrow$ Dashboard Pelanggan (Profil, Riwayat Pesanan, Saldo & Tukar Poin, Testimoni, Pengaduan) $\rightarrow$ Kontak & Lokasi.
* **Admin / Kasir:** Login Admin $\rightarrow$ Dashboard Operasional $\rightarrow$ Kelola Pesanan/POS $\rightarrow$ Kelola Produk & Stok $\rightarrow$ Kelola Pelanggan & Leads $\rightarrow$ Kelola Pengaduan & Testimoni $\rightarrow$ Kelola Promo.
* **Owner (Bulek):** Login Owner $\rightarrow$ Dashboard Executive (KPI & Grafik Varian Terlaris) $\rightarrow$ Laporan Penjualan & Retensi.

### 8.2 Alur Utama Layar (*End-to-End UX Flow*)
1. **Alur Akuisisi & Pemesanan:**
   `Beranda` $\rightarrow$ `Katalog Produk` $\rightarrow$ `Detail Produk (Pilih Varian & Jumlah)` $\rightarrow$ `Keranjang (Pop-up Cross-Selling)` $\rightarrow$ `Login / Registrasi (+20 Poin)` $\rightarrow$ `Checkout (Input Jadwal & Voucher)` $\rightarrow$ `Struk Digital & Status Pending`.
2. **Alur Retensi & Umpan Balik:**
   `Dashboard Pelanggan` $\rightarrow$ `Riwayat Pesanan (Status Selesai)` $\rightarrow$ `Beri Rating & Testimoni (+5 Poin)` / `Tukar Poin ke Voucher` / `Kirim Tiket Pengaduan`.
3. **Alur Operasional Admin:**
   `Login Admin` $\rightarrow$ `Notifikasi Pesanan/Keluhan Baru` $\rightarrow$ `Verifikasi Pesanan & Update Status` / `Balas Tiket Keluhan` $\rightarrow$ `Data Terupdate Real-Time di Dashboard Owner`.

### 8.3 Referensi Desain Visual
* **Palet Warna:** Hangat & tradisional modern (Cokelat/Amber khas bakpia panggang, Ungu lembut sebagai aksen varian Ubi Ungu, dan latar putih bersih).
* **Tautan Wireframe / Mockup Figma:** *[Lampirkan tautan Figma kelompok — PIC: Farhan Tambunan]*.

---

## 9. Kebutuhan Non-Fungsional

1. **Kinerja (*Performance*):** Waktu muat halaman (*page load time*) maksimal $< 3$ detik pada koneksi internet standar; gambar produk dikompresi agar ringan.
2. **Keamanan (*Security*):**
   * Enkripsi kata sandi menggunakan algoritma *hashing* kuat (`bcrypt` / `Argon2`).
   * Proteksi terhadap *SQL Injection* (menggunakan *Prepared Statements* / ORM), *XSS*, dan *CSRF token* pada setiap form.
   * Penerapan *Role-Based Access Control* (RBAC) ketat untuk memisahkan akses `Pelanggan`, `Admin`, dan `Owner`.
3. **Kemudahan Penggunaan (*Usability* & Kompatibilitas):** Antarmuka responsif (*mobile-friendly*) yang nyaman dibuka di *smartphone* (wisatawan) maupun desktop/tablet (kasir toko & Owner), kompatibel dengan browser modern (Chrome, Edge, Safari, Firefox).
4. **Keandalan (*Reliability*):** Transaksi database menggunakan mekanisme *database transaction* saat checkout agar pemotongan stok dan penambahan poin selalu konsisten (tidak setengah tersimpan).

---

## 10. Ketergantungan, Risiko & Mitigasi

| No | Ketergantungan / Risiko | Dampak | Rencana Mitigasi |
| :-: | :--- | :---: | :--- |
| 1 | **Ketergantungan Layanan Eksternal:** Google Maps Embed & tautan *direct* WhatsApp Admin. | Sedang | Menyediakan alamat teks lengkap dan nomor telepon/WA statis sebagai cadangan jika peta gagal dimuat. |
| 2 | **Ketidaksesuaian Data Antar-Dokumen Lama:** Perbedaan aturan poin antara dokumen UTS (1 poin/Rp10rb) dan WS 3/4 (10 poin/Rp10rb). | Sedang | Menetapkan **PRD v1.0 ini (standar WS 3 & WS 4)** sebagai satu-satunya acuan resmi (*Single Source of Truth*) saat *coding* WS 5 & WS 6. |
| 3 | **Adaptasi Staf Toko / Pemilik (Bulek):** Kebiasaan mencatat di nota kertas membuat adopsi sistem baru berisiko lambat. | Tinggi | Merancang antarmuka Admin/POS yang sangat sederhana, berbahasa Indonesia baku/ramah, serta menyediakan panduan penggunaan singkat. |
| 4 | **Keterbatasan Waktu Pengembangan (2 Minggu untuk WS 5):** Risiko fitur tidak selesai tepat waktu (*scope creep*). | Tinggi | Memisahkan rilis secara tegas: fokus 100% pada 5 halaman inti *Acquiring & Enhancing* + database di Worksheet 5, lalu fitur *Retaining* & Admin lanjutan di Worksheet 6. |