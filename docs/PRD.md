# Product Requirements Document (PRD)
## Sistem e-CRM Berbasis Website — Usaha Bakpia Tradisional Bulek Magelang

| Informasi Dokumen | Detail |
| :--- | :--- |
| **Nama Produk** | Website e-CRM Usaha Bakpia Tradisional Bulek Magelang |
| **Versi Dokumen** | v1.0 (Baseline Implementasi Worksheet 5 & 6 — *Single Source of Truth*) |
| **Tanggal** | Desember 2026 |
| **Kelompok / Tim** | Summa Cumlaude (Kelas 12D — Sistem Informasi UMBY) |
| **Anggota Tim** | 1. Kurnia Fadia Nasywa (`241210002`) — Project Leader / Representative Owner<br>2. Cinthia Klaricha Pebrin (`241210003`) — Marketer / Lead Specialist<br>3. Muhammad Farhan Tambunan (`241210038`) — Desainer Grafis (UI/UX & UML)<br>4. Latifa Arif Fatunisa (`241210054`) — Content Writer & Analyst |
| **Dosen Pengampu** | Dr. Ir. Putri Taqwa Prasetyaningrum, S.T., M.T., MCE., MCF |
| **Dokumen Acuan** | Worksheet 1–4, Assessment 1, Laporan UTS CRM, dan Panduan Worksheet 5 |

---

## 1. Ringkasan & Latar Belakang

### 1.1 Ringkasan Produk
**Website e-CRM Bakpia Tradisional Bulek Magelang** adalah aplikasi web terintegrasi yang dirancang untuk mendigitalisasi pengelolaan hubungan pelanggan, katalog produk, pemesanan (*pre-order* & POS kasir), program loyalitas (*loyalty point*), serta analitik bisnis pada UMKM kuliner **Usaha Bakpia Tradisional Bulek** (berdiri sejak 2018 di Jl. Joyoningrat No.rt 06, RW.09, Karanggawang, Jumoyo, Kec. Salam, Kabupaten Magelang, Jawa Tengah 56484; jam operasional `07.30 – 20.00 WIB`).

Produk utama yang dipasarkan dalam kemasan **boks isi 20 pcs** adalah:
1. **Bakpia Rasa Kacang Hijau** — Varian klasik legendaris dengan isian kacang hijau kupas lembut dan kulit *pastry* panggang oven tradisional (harga acuan awal: `Rp38.000 / boks`).
2. **Bakpia Rasa Ubi Ungu** — Varian favorit khas berbahan ubi ungu alami tanpa pemanis buatan dengan cita rasa manis pulen yang pas (harga acuan awal: `Rp42.000 / boks`).

### 1.2 Masalah (*Pain Points*) yang Ingin Diselesaikan
Berdasarkan hasil observasi lapangan, wawancara pemilik/staf, dan analisis *Diagram Fishbone* (Worksheet 2), ditemukan tiga akar masalah paling kritis:
1. **Ketiadaan Platform e-CRM & Database Terpusat (*Single Source of Truth*):** Data kontak pembeli dan riwayat pesanan grosir/hajatan tercecer di buku rekap kertas sehingga tidak dapat dimanfaatkan untuk pemasaran lanjutan.
2. **Operasional Transaksi & Pemesanan Masih Manual:** Pencatatan penjualan dan *pre-order* menggunakan nota kertas memicu *mismatch* stok boks matang di etalase dengan kasir, keterlambatan info ke dapur produksi, serta tingginya risiko *human error*.
3. **Belum Adanya Program Loyalitas & Promosi Terstruktur:** Promosi masih pasif (*word-of-mouth* dan status WhatsApp pribadi), keluhan pelanggan tidak terdokumentasi, dan tidak ada insentif *repeat order* maupun strategi *cross-selling* antarvarian rasa.

### 1.3 Konteks Bisnis & Strategi e-CRM
Sistem ini dibangun di atas tiga pilar strategi CRM:
* **Acquiring (Akuisisi):** Menarik pelanggan baru melalui Landing Page, Katalog Digital Interaktif 24/7, integrasi peta lokasi, serta *Lead Capture* / Registrasi Akun dengan bonus poin awal (`+20 poin`).
* **Enhancing (Pengembangan Nilai):** Meningkatkan nilai transaksi (*basket size*) melalui Database Master Terpusat, POS Kasir terintegrasi stok, dan rekomendasi otomatis *Cross-Selling* / *Up-Selling*.
* **Retaining (Retensi):** Mempertahankan pelanggan jangka panjang melalui Program Loyalitas berjenjang (*Silver, Gold, Platinum*), Manajemen Pengaduan & Testimoni, serta Kampanye Promo personal.

---

## 2. Tujuan & Metrik Sukses

| Pilar / Area | Tujuan Bisnis | Metrik Sukses (KPI) | Target |
| :--- | :--- | :--- | :--- |
| **Acquiring** | Mempermudah calon pelanggan menemukan produk & mendaftar secara mandiri. | Jumlah *leads* / akun pelanggan terdaftar baru per bulan. | >= 50 akun baru / bulan (awal minimal 20 *leads* aktif). |
| **Acquiring** | Mengurangi pertanyaan berulang soal harga & stok via WhatsApp manual. | Penurunan waktu respon informasi katalog & pemesanan. | Akses katalog *real-time* 24/7 (waktu muat < 3 detik). |
| **Enhancing** | Meningkatkan nilai transaksi melalui *cross-selling* & *up-selling*. | *Average Order Value* (AOV) & tingkat adopsi paket *bundling*. | >= 20% transaksi mengambil rekomendasi *bundling* Kacang Hijau + Ubi Ungu. |
| **Enhancing** | Menghilangkan selisih (*mismatch*) stok boks matang vs catatan kasir. | Akurasi sinkronisasi stok antara POS/Web dan dapur. | 100% transaksi otomatis memotong stok di database. |
| **Retaining** | Meningkatkan pembelian berulang (*repeat order*) pelanggan setia. | *Repeat Order Rate* & tingkat penukaran *loyalty point*. | >= 30% pelanggan melakukan transaksi ulang dalam 60 hari. |
| **Retaining** | Mendokumentasikan & menyelesaikan keluhan secara cepat. | Waktu penyelesaian tiket pengaduan (*Resolution Time*). | 100% keluhan tercatat dengan status jelas, ditanggapi <= 24 jam. |

---

## 3. Target Pengguna (Persona)

### 3.1 Pengguna Eksternal (Pelanggan — Berdasarkan Segmentasi & Portofolio CPM)
1. **Pelanggan Grosir / Pemesan Hajatan (`grosir_hajatan` | Kontribusi ±50% — Strategi: *Protect*)**
   * **Profil:** Panitia pernikahan, arisan, khitanan, syukuran, atau instansi yang memesan `> 10 boks` secara *pre-order*.
   * **Skenario:** Membuka website untuk mengecek harga grosir, memastikan jadwal produksi, melakukan *pre-order* online, serta menikmati diskon khusus *Platinum Member*.
2. **Wisatawan / Pembeli Oleh-Oleh (`wisatawan` | Kontribusi ±35% — Strategi: *Enhance*)**
   * **Profil:** Wisatawan domestik ke kawasan Magelang/Borobudur/DIY yang membeli `2–5 boks` oleh-oleh.
   * **Skenario:** Mencari oleh-oleh khas Magelang via browser HP, mengecek lokasi Google Maps & varian rasa, lalu memesan paket *bundling* Kacang Hijau + Ubi Ungu.
3. **Pelanggan Retail Lokal / Konsumsi Harian (`retail_lokal` | Kontribusi ±15% — Strategi: *Start & Win Back*)**
   * **Profil:** Masyarakat sekitar Magelang yang membeli `1–2 boks` rutin untuk konsumsi keluarga.
   * **Skenario:** Mendaftar akun untuk mendapatkan bonus 20 poin awal, mengumpulkan poin dari setiap pembelian, dan menukarkannya dengan voucher diskon/boks gratis.

### 3.2 Pengguna Internal
4. **Admin / Kasir / Marketer (`admin`)**
   * **Profil:** Staf operasional toko dan pemasaran digital Bakpia Bulek.
   * **Skenario:** Memverifikasi *pre-order* online, mencatat transaksi toko langsung via POS, memperbarui stok boks harian, menanggapi tiket pengaduan, dan mengelola promo/kampanye.
5. **Owner / Pemilik Usaha — Bulek (`owner`)**
   * **Profil:** Pemilik usaha dan pengambil keputusan strategis.
   * **Skenario:** Memantau *Dashboard Executive* secara *real-time* (omzet, varian terlaris, pertumbuhan pelanggan, status keluhan) dan mengunduh laporan periodik.

---

## 4. User Stories & Acceptance Criteria

### 4.1 Aktor: Pelanggan (`pelanggan`)
* **US-01 (Registrasi & Login — *Acquiring* | UC-01):**
  * *Story:* Sebagai **Pelanggan**, saya ingin mendaftar akun baru dan login ke website, agar data saya tersimpan, mendapatkan bonus 20 poin awal, dan bisa memantau pesanan saya.
  * *Acceptance Criteria:*
    * Form registrasi memvalidasi Nama, Email (unik), No. WhatsApp (unik), Segmen opsional, dan Password (min. 6 karakter).
    * Password tersimpan dalam bentuk terenkripsi (*hashed* `bcrypt`).
    * Akun baru otomatis mendapatkan role `pelanggan`, status `Silver`, saldo `20 poin`, masa berlaku poin `+6 bulan`, dan catatan riwayat di `point_histories`.
    * Login berhasil mengarahkan pengguna sesuai role (`pelanggan` ke Dashboard Pelanggan, `admin` ke Panel Admin, `owner` ke Dashboard Executive); login gagal menampilkan pesan error Bahasa Indonesia yang jelas.
* **US-02 (Katalog Produk & Lokasi — *Acquiring* | UC-02):**
  * *Story:* Sebagai **Pelanggan**, saya ingin melihat katalog Bakpia Kacang Hijau & Ubi Ungu beserta harga, stok harian, dan peta lokasi tanpa harus login, agar saya bisa memutuskan pembelian dengan cepat.
  * *Acceptance Criteria:*
    * Menampilkan foto produk, nama varian, harga per boks (isi 20 pcs), deskripsi/komposisi, dan jumlah stok tersedia secara *real-time*.
    * Menampilkan alamat rumah produksi Jl. Joyoningrat No.rt 06, RW.09, Karanggawang, Jumoyo, Kec. Salam, Kabupaten Magelang, Jawa Tengah 56484, jam operasional (`07.30 – 20.00 WIB`), kontak WhatsApp, dan sematan Google Maps.
* **US-03 (Pemesanan / Pre-Order & Cross-Selling — *Acquiring & Enhancing* | UC-03):**
  * *Story:* Sebagai **Pelanggan**, saya ingin memesan bakpia melalui keranjang/checkout online dan melihat penawaran *bundling*, agar saya mendapatkan harga terbaik dan bukti pesanan digital.
  * *Acceptance Criteria:*
    * Sistem menolak jika jumlah boks yang diminta melebihi stok harian tersedia.
    * Jika memesan `>= 3 boks` Kacang Hijau dan belum ada Ubi Ungu di keranjang, sistem menampilkan rekomendasi *cross-selling* *"Tambah 1 Boks Bakpia Ubi Ungu dengan potongan harga Rp3.000!"*.
    * Jika total boks `>= 15 boks`, sistem menampilkan penawaran *up-selling* ke **Paket Hantaran Premium 20 Boks** (gratis stiker ucapan acara).
    * Pelanggan dapat memasukkan kode promo atau kode voucher hasil penukaran poin loyalitas (jika punya).
    * Saat konfirmasi checkout, stok produk berkurang secara atomik (`DB::transaction`) dan struk digital berkode unik (misal `BBM-YYYYMMDD-XXXX`) diterbitkan; penambahan poin transaksi (`kelipatan Rp10.000 = +10 poin`) dicatat sesuai siklus penyelesaian transaksi yang konsisten.
* **US-04 (Profil, Riwayat Transaksi & Loyalty Point — *Enhancing & Retaining* | UC-04):**
  * *Story:* Sebagai **Pelanggan**, saya ingin melihat riwayat pesanan, status pesanan, level member, dan menukarkan poin loyalitas, agar saya bisa melacak transaksi dan mendapatkan *reward*.
  * *Acceptance Criteria:*
    * Menampilkan data profil akun, daftar riwayat pesanan beserta detail item dan status (`pending`, `diproses`, `selesai`, `dibatalkan`).
    * Menampilkan saldo poin aktif, tanggal kedaluwarsa poin, riwayat mutasi poin, dan level member (`Silver` / `Gold` / `Platinum`).
    * Pada Progres 2 (WS 6), pelanggan dapat menukar `100 poin` (voucher diskon Rp5.000) atau `250 poin` (voucher gratis 1 boks) jika saldo mencukupi.
* **US-05 (Testimoni & Pengaduan — *Retaining* | UC-05 & UC-06):**
  * *Story:* Sebagai **Pelanggan**, saya ingin memberikan ulasan/rating bintang serta mengirim pengaduan jika ada kendala, agar suara saya didengar dan ditindaklanjuti.
  * *Acceptance Criteria:*
    * Form testimoni menerima rating `1–5 bintang` dan komentar pada pesanan berstatus `selesai`, serta otomatis menambah `+5 poin` (1 kali per pesanan).
    * Form pengaduan mencatat kategori keluhan & pesan, menerbitkan `ticket_code` unik dengan status `open`, dan menampilkan balasan resmi Admin saat sudah ditanggapi.

### 4.2 Aktor: Admin / Kasir / Marketer (`admin`)
* **US-06 (Kelola Pelanggan & Leads — *Acquiring & Enhancing* | UC-07):**
  * *Story:* Sebagai **Admin**, saya ingin melihat, menambah, mengubah, dan memfilter data pelanggan/leads berdasarkan level member atau segmen, agar saya bisa melakukan *follow-up* yang tepat sasaran.
  * *Acceptance Criteria:*
    * Tabel CRUD data pelanggan/leads berfungsi penuh dengan fitur pencarian & filter segmen (`grosir_hajatan`, `wisatawan`, `retail_lokal`) maupun tier (`Silver`, `Gold`, `Platinum`).
    * Validasi mencegah duplikasi email atau nomor WhatsApp.
* **US-07 (Kelola Produk, Stok & Transaksi POS — *Enhancing* | UC-03 & UC-08):**
  * *Story:* Sebagai **Admin/Kasir**, saya ingin memperbarui stok boks harian, memverifikasi pesanan online, dan mencatat penjualan kasir (POS), agar stok selalu akurat.
  * *Acceptance Criteria:*
    * Admin dapat menambah/edit produk, harga, foto, status aktif, dan kuota stok boks matang harian.
    * Admin dapat mencatat transaksi langsung di kasir (POS), mengubah status pesanan online (`pending` -> `diproses` -> `selesai` / `dibatalkan`), dan melihat/mencetak struk digital.
* **US-08 (Kelola Promo, Keluhan & Kampanye — *Retaining* | UC-06 & UC-08):**
  * *Story:* Sebagai **Admin**, saya ingin menanggapi tiket pengaduan pelanggan dan membuat kode promo/kampanye, agar kepuasan pelanggan terjaga.
  * *Acceptance Criteria:*
    * Admin dapat mengisi tanggapan resmi pada tiket pengaduan dan mengubah status tiket menjadi `in_progress` atau `resolved`.
    * Admin dapat membuat/mengedit kode promo dengan tipe potongan (`nominal`/`percent`), minimum order, target level member, dan masa berlaku.

### 4.3 Aktor: Owner / Bulek (`owner`)
* **US-09 (Dashboard Executive & Laporan — *Enhancing & Retaining* | UC-09):**
  * *Story:* Sebagai **Owner**, saya ingin memantau ringkasan omzet, varian terlaris, jumlah pelanggan baru, dan laporan periodik, agar saya dapat mengambil keputusan kapasitas produksi dengan tepat.
  * *Acceptance Criteria:*
    * Dashboard Executive menampilkan KPI cards (*Total Omzet*, *Total Pesanan & Boks Terjual*, *Total Pelanggan/Leads*, *Status Tiket Keluhan & Rating*) serta grafik perbandingan penjualan **Bakpia Kacang Hijau vs Bakpia Ubi Ungu**.
    * Laporan penjualan & retensi dapat difilter berdasarkan rentang tanggal (harian, mingguan, bulanan) dan diekspor/dicetak.

---

## 5. Ruang Lingkup Implementasi (Selaras Ketentuan Worksheet 5 & Worksheet 6)

### 5.1 In-Scope — Progres 1 (Target Worksheet 5: *Acquiring & Enhancing*)
Sesuai instruksi Soal Worksheet 5 Bagian C (poin 1–3), target fungsional penuh (terhubung database MySQL, bukan *mockup*) pada Progres 1 meliputi:
1. **Lingkungan & Basis Data Relasional:** Proyek Laravel 11 (PHP 8.2) terhubung ke MySQL (`ecrm_bakpia_bulek`) dengan **8 tabel relasional** (melampaui syarat minimal 6 tabel) beserta *seeder* data awal dan repositori Git (minimal 5 *commit* dari anggota berbeda).
2. **Halaman 1 — Beranda (`Home` | Strategi: *Acquiring*):** Profil singkat Usaha Bakpia Tradisional Bulek Magelang, *hero banner* CTA pemesanan, menu navigasi responsif, *highlight* 2 varian produk unggulan, ulasan pilihan, dan banner info promo aktif.
3. **Halaman 2 — Produk / Katalog & Lokasi (`Products` | Strategi: *Acquiring*):** Daftar produk Bakpia Kacang Hijau & Bakpia Ubi Ungu (boks isi 20 pcs), foto produk, harga, deskripsi komposisi, indikator stok harian *real-time*, jam operasional, kontak WhatsApp, dan peta lokasi Google Maps Dusun Karanggawang.
4. **Halaman 3 — Detail Produk + Keranjang / Pemesanan (`Product Detail, Cart & Checkout` | Strategi: *Acquiring & Enhancing*):** Pemilihan jumlah boks, validasi ketersediaan stok harian, rekomendasi otomatis *Cross-Selling* (diskon Rp3.000 Ubi Ungu untuk pembelian >= 3 boks Kacang Hijau) & *Up-Selling* (>= 15 boks ke Paket Hantaran 20 boks), penerapan kode promo, proses checkout ke database (potong stok otomatis), dan halaman struk digital pesanan.
5. **Halaman 4 — Registrasi & Login Pelanggan (`Auth` | Strategi: *Acquiring*):** Formulir pendaftaran pelanggan baru dengan pemberian otomatis **bonus `+20 poin` awal** dan tier `Silver`, login multi-role (`pelanggan`, `admin`, `owner`), serta proteksi *middleware* RBAC.
6. **Halaman 5 — Profil & Riwayat Pelanggan (`Customer Dashboard` | Strategi: *Enhancing*):** Ringkasan akun pelanggan, badge tier member (`Silver`/`Gold`/`Platinum`), informasi saldo poin & masa berlaku, riwayat mutasi poin awal, serta tabel riwayat transaksi lengkap beserta detail struk dan status pesanan (`pending`, `diproses`, `selesai`, `dibatalkan`).

### 5.2 In-Scope — Progres 2 (Target Worksheet 6: *Retaining, Panel Admin/Owner & Testing*)
1. **Modul Testimoni / Review (*Retaining*):** Input rating bintang (1–5) & ulasan pada pesanan selesai dengan insentif otomatis `+5 poin` serta penayangan testimoni di halaman publik.
2. **Modul Pengaduan / Contact (*Retaining*):** Sistem tiket keluhan pelanggan (`ticket_code`, kategori, status tiket) dan fitur tanggapan resmi oleh Admin.
3. **Modul Loyalty Point & Penukaran Voucher Mandiri (*Retaining*):** Halaman katalog *reward* pelanggan untuk menukar `100 poin` (Voucher Diskon Rp5.000) atau `250 poin` (Voucher Gratis 1 Boks) menjadi kode voucher aktif, disertai pembaruan otomatis tier member (`Silver` -> `Gold` -> `Platinum`).
4. **Panel Dashboard Admin & Kasir POS (TailAdmin Laravel — *Enhancing & Retaining*):** Dashboard operasional harian, modul Kasir POS toko fisik, verifikasi & pembaruan status *pre-order* online (otomatis mengkreditkan poin transaksi `+10 poin` per kelipatan Rp10.000 saat pesanan selesai), CRUD Produk & Stok Boks Harian, CRUD Pelanggan & Leads (beserta filter segmen), serta CRUD Promo/Kampanye.
5. **Panel Dashboard Executive Owner (TailAdmin Laravel — *Enhancing & Retaining*):** KPI eksekutif *real-time*, grafik tren omzet & komparasi varian Kacang Hijau vs Ubi Ungu, laporan segmentasi pelanggan, serta filter/cetak laporan periodik.
6. **Pengujian Black Box Testing:** Pengujian fungsional menyeluruh skenario normal dan skenario alternatif (*edge cases*) untuk seluruh modul.

### 5.3 Out-of-Scope (Di Luar Rilis Saat Ini)
* Integrasi *payment gateway* otomatis pihak ketiga (Midtrans/Xendit) — pembayaran menggunakan simulasi Tunai/Bayar di Toko, QRIS Statis, atau Transfer Bank dengan verifikasi manual oleh Admin/Kasir.
* Integrasi API ongkos kirim ekspedisi otomatis (RajaOngkir/JNE) — fokus pada *pickup* di Rumah Produksi Dusun Karanggawang atau kesepakatan kurir lokal via WhatsApp.
* Aplikasi mobile *native* (Android/iOS) — sistem dibangun sebagai *Responsive Web Application*.

---

## 6. Kebutuhan Fungsional & Aturan Bisnis

### 6.1 Aturan Bisnis Program Loyalitas (Standar Terpadu WS 3 & WS 4)
* **Perolehan Poin (`earn`):**
  * Registrasi akun baru pertama kali: **`+20 poin`**.
  * Transaksi pembelian selesai (kelipatan Rp10.000): **`+10 poin`** (berlaku pembulatan ke bawah dari total bayar bersih: `floor(total_price / 10000) * 10`, misal transaksi `Rp38.000` = **`+30 poin`**).
  * Pengisian ulasan & rating bintang setelah transaksi selesai: **`+5 poin`** per transaksi.
* **Tingkatan Member (*Membership Tier*):**
  * **Silver Member:** Akumulasi `0 – 299 poin` (otomatis saat mendaftar).
  * **Gold Member:** Akumulasi `300 – 799 poin` **atau** minimal `>= 5 kali transaksi` selesai.
  * **Platinum Member:** Akumulasi `>= 800 poin` **atau** total akumulasi pembelian `>= 30 boks` (mendapat prioritas kuota produksi harian + diskon khusus 10% untuk pemesanan paket hajatan `> 10 boks`).
* **Penukaran Poin (*Reward* — `redeem`):**
  * `100 poin` = Voucher potongan harga **Rp5.000** untuk transaksi berikutnya.
  * `250 poin` = Voucher **Gratis 1 Boks** Bakpia (pilihan Kacang Hijau atau Ubi Ungu, isi 20 pcs).
* **Masa Berlaku Poin:** Berlaku **6 bulan (180 hari)** sejak tanggal transaksi terakhir; diperpanjang otomatis selama 6 bulan ke depan apabila pelanggan melakukan minimal 1 transaksi baru sebelum tanggal kedaluwarsa.

### 6.2 Aturan Bisnis Cross-Selling & Up-Selling
* **Pemicu Cross-Selling:** Jika keranjang berisi `>= 3 boks` **Bakpia Kacang Hijau** dan belum ada **Bakpia Ubi Ungu**, sistem menampilkan penawaran interaktif satu-klik: *"Tambah 1 Boks Bakpia Ubi Ungu dengan potongan harga Rp3.000!"*.
* **Pemicu Up-Selling (Grosir/Hajatan):** Jika total boks di keranjang `>= 15 boks` (dan `< 20 boks`), sistem menawarkan *upgrade* ke **Paket Hantaran Premium 20 Boks** (gratis stiker & kartu ucapan acara pernikahan/arisan/syukuran).

### 6.3 Edge Cases & Aturan Validasi Data

| Kasus / Kondisi Ekstrem (*Edge Case*) | Perilaku Sistem yang Diharapkan |
| :--- | :--- |
| **Stok tidak mencukupi saat checkout** | Sistem menolak transaksi, menampilkan pesan *"Stok boks tidak mencukupi (tersisa X boks)"*, dan mengarahkan pelanggan menyesuaikan jumlah atau menghubungi Admin untuk jadwal *pre-order* produksi berikutnya. |
| **Email / No. WA sudah terdaftar** | Sistem menolak registrasi/tambah pelanggan baru dengan pesan *"Email atau Nomor WhatsApp sudah terdaftar di sistem"*. |
| **Saldo poin kurang saat tukar reward** | Tombol penukaran dinonaktifkan atau menampilkan peringatan *"Saldo poin Anda belum mencukupi untuk reward ini"*. |
| **Poin sudah melewati masa berlaku 6 bulan** | Sistem menandai poin kedaluwarsa dan tidak mengizinkan penukaran poin yang sudah kedaluwarsa. |
| **Kolom wajib kosong / format salah** | Validasi sisi *client* dan *server* menahan pengiriman form dan menyorot kolom terkait menggunakan pesan Bahasa Indonesia tanpa menghapus isian lain (`old()`). |
| **Akses halaman Admin/Owner oleh Pelanggan** | *Middleware* autentikasi RBAC menolak akses (*HTTP 403 Forbidden* atau *Redirect* aman ke halaman sesuai role). |

---

## 7. Rancangan Basis Data & Arsitektur Teknis (Acuan Worksheet 5 D1 & D2)

### 7.1 Spesifikasi Lingkungan Pengembangan (*Tech Stack* Terpilih)

| Komponen (Tabel D1 WS 5) | Spesifikasi yang Digunakan |
| :--- | :--- |
| **Bahasa Pemrograman** | PHP 8.2 (`PHP 8.2.12`) & JavaScript (ES6+) |
| **Framework** | Laravel 11.x + Blade Template + Tailwind CSS + TailAdmin Laravel (Panel Admin & Owner) |
| **Database** | MySQL / MariaDB (`ecrm_bakpia_bulek`) |
| **Web Server Lokal** | XAMPP (Apache + MariaDB 10.4.32) / Laravel Development Server (`php artisan serve`) |
| **Tools Desain / UML** | Figcraft / Figma (UI/UX), Draw.io / Lucidchart (Use Case, Activity Diagram, & ERD) |
| **Versi Kontrol** | Git (`v2.53`) & GitHub Repository |

### 7.2 Skema Basis Data Relasional (8 Tabel — Memenuhi Syarat Minimal 6 Tabel WS 5)

| No | Nama Tabel | Field Utama | Relasi |
| :-: | :--- | :--- | :--- |
| 1 | `users` | `id` (PK), `name`, `email` (unique), `phone` (unique), `password`, `role` (`pelanggan`/`admin`/`owner`), `segment` (`grosir_hajatan`/`wisatawan`/`retail_lokal`), `address`, `level_member` (`Silver`/`Gold`/`Platinum`), `points`, `points_expired_at`, `timestamps` | `1–n` ke `orders`, `testimonials`, `complaints`, `point_histories` |
| 2 | `products` | `id` (PK), `name`, `slug` (unique), `variant`, `description`, `composition`, `price`, `box_content` (default `20`), `stock`, `photo`, `is_active`, `timestamps` | `1–n` ke `order_items` |
| 3 | `promos` | `id` (PK), `code` (unique), `user_id` (FK, nullable — khusus voucher personal hasil tukar poin), `title`, `description`, `discount_type` (`nominal`/`percent`), `discount_value`, `min_order`, `target_level` (`all`/`Silver`/`Gold`/`Platinum`), `usage_limit`, `used_count`, `valid_until`, `is_active`, `timestamps` | `1–n` ke `orders`; `n–1` opsional ke `users` |
| 4 | `orders` | `id` (PK), `order_code` (unique), `user_id` (FK), `promo_id` (FK, nullable), `order_source` (`web`/`pos`), `subtotal`, `discount`, `cross_sell_discount`, `total_price`, `total_boxes`, `points_earned`, `payment_method` (`tunai`/`qris`/`transfer`), `payment_status` (`unpaid`/`paid`), `pickup_date`, `greeting_card_note`, `notes`, `status` (`pending`/`diproses`/`selesai`/`dibatalkan`), `timestamps` | `n–1` ke `users`, `promos`; `1–n` ke `order_items`, `point_histories`; `1–1` ke `testimonials` |
| 5 | `order_items` | `id` (PK), `order_id` (FK), `product_id` (FK), `quantity`, `unit_price`, `is_cross_sell`, `subtotal`, `timestamps` | `n–1` ke `orders`, `products` |
| 6 | `testimonials` | `id` (PK), `user_id` (FK), `order_id` (FK, unique), `rating` (`1–5`), `comment`, `is_published`, `timestamps` | `n–1` ke `users`; `1–1` ke `orders` |
| 7 | `complaints` | `id` (PK), `ticket_code` (unique), `user_id` (FK), `order_id` (FK, nullable), `category`, `message`, `status` (`open`/`in_progress`/`resolved`), `admin_response`, `responded_by` (FK, nullable), `responded_at`, `timestamps` | `n–1` ke `users` ( dan opsional ke `orders`) |
| 8 | `point_histories` | `id` (PK), `user_id` (FK), `order_id` (FK, nullable), `type` (`earn`/`redeem`/`expire`), `points`, `balance_after`, `description`, `timestamps` | `n–1` ke `users`, `orders` |

### 7.3 Diagram Relasi Entitas (ERD — Acuan Visual Worksheet 5 D2)

```mermaid
erDiagram
    USERS ||--o{ ORDERS : "melakukan"
    USERS ||--o{ TESTIMONIALS : "menulis"
    USERS ||--o{ COMPLAINTS : "mengirim"
    USERS ||--o{ POINT_HISTORIES : "memiliki"
    USERS ||--o{ PROMOS : "memiliki_voucher"
    PROMOS ||--o{ ORDERS : "diterapkan_pada"
    ORDERS ||--|{ ORDER_ITEMS : "memuat"
    PRODUCTS ||--o{ ORDER_ITEMS : "tercatat_di"
    ORDERS ||--o| TESTIMONIALS : "diulas_pada"
    ORDERS ||--o{ COMPLAINTS : "terkait_dengan"
    ORDERS ||--o{ POINT_HISTORIES : "menghasilkan"
```

---

## 8. Desain & Alur Pengguna (UX Flow)

### 8.1 Struktur Navigasi (*Sitemap*)
* **Publik / Pelanggan:** Beranda (`Home`) -> Katalog Produk & Lokasi (`Products`) -> Detail Produk & Keranjang (`Cart/Checkout`) -> Registrasi / Login -> Dashboard Pelanggan (Profil, Riwayat Pesanan & Struk, Saldo & Tukar Poin, Testimoni, Tiket Pengaduan).
* **Admin / Kasir (TailAdmin Panel):** Login -> Dashboard Operasional -> Kasir POS & Kelola Pesanan -> Kelola Produk & Stok -> Kelola Pelanggan & Leads -> Kelola Pengaduan & Testimoni -> Kelola Promo & Kampanye.
* **Owner / Bulek (TailAdmin Panel):** Login -> Dashboard Executive (KPI & Grafik Varian Terlaris) -> Laporan Penjualan, Segmentasi, & Retensi Periodik.

### 8.2 Alur Utama Layar (*End-to-End UX Flow*)
1. **Alur Akuisisi & Pemesanan (Progres 1 — WS 5):**
   `Beranda` -> `Katalog Produk` -> `Detail Produk (Pilih Varian & Jumlah Boks)` -> `Keranjang (Rekomendasi Cross-Selling / Up-Selling)` -> `Login / Registrasi (+20 Poin)` -> `Checkout (Input Jadwal Ambil & Kode Promo)` -> `Struk Digital & Riwayat Pesanan (Status Pending)`.
2. **Alur Retensi & Umpan Balik (Progres 2 — WS 6):**
   `Dashboard Pelanggan` -> `Riwayat Pesanan (Status Selesai)` -> `Beri Rating & Testimoni (+5 Poin)` / `Tukar Poin ke Voucher (100 atau 250 Poin)` / `Kirim Tiket Pengaduan`.
3. **Alur Operasional Admin & Monitoring Owner (Progres 2 — WS 6):**
   `Login Admin` -> `Notifikasi Pesanan / Keluhan Baru` -> `Input Kasir POS / Verifikasi Pre-Order & Update Status Selesai (+Poin Pelanggan)` / `Balas Tiket Keluhan` -> `Data Teragregasi Real-Time di Dashboard Executive Owner`.

### 8.3 Referensi Desain Visual
* **Palet Warna Storefront:** Hangat & tradisional modern — Cokelat/Amber panggang khas kulit bakpia (`amber-700` / `amber-800`), aksen Ungu lembut khas varian Ubi Ungu (`purple-700` / `purple-100`), serta latar krem/putih hangat (`stone-50` / `amber-50`).
* **Panel Internal (Admin & Owner):** Layout profesional berbasis **TailAdmin Laravel** yang bersih, terstruktur, responsif, dan 100% menggunakan identitas Usaha Bakpia Tradisional Bulek Magelang.
* **PIC Desain UI/UX & UML:** Muhammad Farhan Tambunan (`241210038`).

---

## 9. Kebutuhan Non-Fungsional

1. **Kinerja (*Performance*):** Waktu muat halaman (*page load time*) maksimal `< 3 detik` pada koneksi standar; kueri database menggunakan *eager loading* (`with()`) untuk mencegah *N+1 query* dan aset gambar produk dioptimalkan.
2. **Keamanan (*Security*):**
   * Enkripsi kata sandi menggunakan algoritma *hashing* kuat (`bcrypt`).
   * Proteksi penuh terhadap *SQL Injection* (Eloquent ORM / *Prepared Statements*), *XSS* (Blade escaping `{{ }}`), dan *CSRF token* (`@csrf`) pada seluruh form.
   * Penerapan *Role-Based Access Control* (RBAC) ketat untuk memisahkan hak akses `pelanggan`, `admin`, dan `owner`.
3. **Kemudahan Penggunaan (*Usability* & Kompatibilitas):** Antarmuka berbahasa Indonesia yang ramah UMKM, responsif (*mobile-first* untuk pelanggan wisatawan di smartphone, serta nyaman di layar tablet/desktop untuk kasir toko & Owner).
4. **Keandalan (*Reliability*):** Seluruh operasi kritis (checkout pemesanan, pemotongan stok, pencatatan POS, dan penukaran poin) wajib dibungkus dalam `DB::transaction()` agar integritas stok dan poin terjamin 100%.

---

## 10. Ketergantungan, Risiko & Mitigasi

| No | Ketergantungan / Risiko | Dampak | Rencana Mitigasi |
| :-: | :--- | :---: | :--- |
| 1 | **Ketergantungan Layanan Eksternal:** Google Maps Embed & tautan *direct* WhatsApp Admin. | Sedang | Menyediakan alamat teks lengkap (Jl. Joyoningrat No.rt 06, RW.09, Karanggawang, Jumoyo, Kec. Salam, Kabupaten Magelang, Jawa Tengah 56484), petunjuk arah tertulis, dan nomor WhatsApp statis sebagai cadangan. |
| 2 | **Ketidaksesuaian Data Antar-Dokumen Lama:** Perbedaan aturan poin pada dokumen UTS (1 poin/Rp10rb) dengan WS 3 & WS 4 (10 poin/Rp10rb). | Sedang | Menetapkan **PRD v1.0 ini (standar terpadu WS 3 & WS 4)** beserta `docs/project_rules.md` sebagai satu-satunya acuan resmi (*Single Source of Truth*) pada implementasi WS 5 & WS 6. |
| 3 | **Kompatibilitas Environment PHP 8.2:** Laravel 12+ atau beberapa pustaka terbaru membutuhkan PHP >= 8.3/8.4. | Tinggi | Mengunci versi framework pada **Laravel 11.x** (`"php": "^8.2"`) yang kompatibel penuh dengan PHP 8.2.12 XAMPP lokal. |
| 4 | **Adaptasi Staf Toko / Pemilik (Bulek):** Kebiasaan mencatat manual di buku nota kertas. | Tinggi | Merancang antarmuka Admin/POS dan Dashboard Owner berbasis TailAdmin yang ringkas, berbahasa Indonesia sehari-hari yang jelas, tanpa istilah teknis membingungkan. |
| 5 | **Keterbatasan Waktu Pengembangan:** Risiko *scope creep* antara target WS 5 dan WS 6. | Tinggi | Mengikuti tahapan terstruktur di `docs/progress.md`: menuntaskan 100% fondasi database + 5 halaman fungsional *Acquiring & Enhancing* di Progres 1 (WS 5) sebelum lanjut ke modul *Retaining* & Admin/Owner penuh di Progres 2 (WS 6). |
