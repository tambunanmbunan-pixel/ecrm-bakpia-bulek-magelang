# Design Specification (UI/UX Blueprint)
## Website e-CRM Usaha Bakpia Tradisional Bulek Magelang

| Informasi Desain | Detail Spesifikasi |
| :--- | :--- |
| **Nama Proyek Desain** | `e-CRM Usaha Bakpia Tradisional Bulek Magelang — UI/UX Design System` |
| **Platform Desain** | **ArtCraft FigCraft `v0.18.1`** (`figcraft-cli.exe` via MCP `stdio` + Automation Read/Write Roots) |
| **File Proyek Native** | `designs/ecrm_bakpia_bulek_magelang.figcraft` (`149 KB` • `1.564 Nodes` • `3 Pages` • `10 Top-Level Frames`) |
| **File Design Tokens** | `designs/tokens/bakpia_bulek.variables.json` & `designs/tokens/bakpia_bulek_theme.css` (`18 Variables`) |
| **Folder Render Visual** | `designs/exports/` (`10` PNG Layar Individual + `2` PNG Overview Kanvas) |
| **PIC Desain UI/UX** | Muhammad Farhan Tambunan (`241210038`) — Kelompok Summa Cumlaude (Kelas 12D SI UMBY) |
| **Acuan Dokumen** | `docs/PRD.md` (v1.0) & `docs/project_rules.md` |

---

## 1. Referensi Proyek & Inventaris Node FigCraft

Seluruh rancangan antarmuka disimpan dalam format native FigCraft di `designs/ecrm_bakpia_bulek_magelang.figcraft` dan dapat langsung dibuka atau diedit di aplikasi desktop **FigCraft** (`C:\Program Files\ArtCraft\FigCraft\figcraft.exe`).

### 1.1 Struktur Halaman (Pages) & ID Frame FigCraft

| Page ID | Nama Halaman FigCraft | Kode Layar | Frame Node ID | Nama Frame di Kanvas | Dimensi (px) | Strategi CRM | Target Rilis |
| :-: | :--- | :-: | :-: | :--- | :-: | :---: | :---: |
| `1` | `00 - Design System & Komponen UI` | **DS-01** | `2` | `DS-01 - Design System & Komponen Inti` | `1440 × 1201` | Fondasi UI | WS 5 & WS 6 |
| `118` | `01 - Bagian A: Pelanggan (WS 5)` | **A1** | `119` | `A1 - Beranda (Home) [Desktop 1440]` | `1440 × 2040` | *Acquiring* | Progres 1 (WS 5) |
| `118` | `01 - Bagian A: Pelanggan (WS 5)` | **A1-M** | `314` | `A1-M - Beranda (Responsive Mobile 402x874)` | `402 × 856` | *Acquiring* | Progres 1 (WS 5) |
| `118` | `01 - Bagian A: Pelanggan (WS 5)` | **A2** | `361` | `A2 - Katalog Produk & Lokasi [Desktop 1440]` | `1440 × 1638` | *Acquiring* | Progres 1 (WS 5) |
| `118` | `01 - Bagian A: Pelanggan (WS 5)` | **A3** | `543` | `A3 - Detail Produk, Keranjang & Checkout Pre-Order [Desktop 1440]` | `1440 × 1538` | *Acquiring & Enhancing* | Progres 1 (WS 5) |
| `118` | `01 - Bagian A: Pelanggan (WS 5)` | **A4** | `730` | `A4 - Registrasi (+20 Poin) & Login Multi-Role [Desktop 1440]` | `1440 × 1259` | *Acquiring* | Progres 1 (WS 5) |
| `118` | `01 - Bagian A: Pelanggan (WS 5)` | **A5** | `851` | `A5 - Dashboard Profil & Riwayat Pelanggan [Desktop 1440]` | `1440 × 1245` | *Enhancing* | Progres 1 (WS 5) |
| `1042` | `02 - Bagian B: Retaining, Admin & Owner (WS 6)` | **B6** | `1043` | `B6 - Retaining: Penukaran Poin, Testimoni & Tiket Keluhan [Desktop 1440]` | `1440 × 1444` | *Retaining* | Progres 2 (WS 6) |
| `1042` | `02 - Bagian B: Retaining, Admin & Owner (WS 6)` | **B7** | `1186` | `B7 - Dashboard Admin, Leads, Stok & Kasir POS (TailAdmin) [Desktop 1440]` | `1440 × 1085` | *Enhancing & Retaining* | Progres 2 (WS 6) |
| `1042` | `02 - Bagian B: Retaining, Admin & Owner (WS 6)` | **B8** | `1385` | `B8 - Executive Dashboard Owner Bulek (TailAdmin) [Desktop 1440]` | `1440 × 1028` | *Enhancing & Retaining* | Progres 2 (WS 6) |

### 1.2 Daftar Prototype Flow Terpasang di FigCraft
1. **`Alur Pelanggan Progres 1 (WS 5)`** (Start Frame ID `119`): Menghubungkan navigasi klik dari `A1 (Beranda)` -> `A2 (Katalog & Lokasi)` -> `A3 (Detail, Keranjang & Checkout)` -> `A5 (Dashboard & Struk Pelanggan)`, serta `A4 (Login/Registrasi)` -> `A5`.
2. **`Alur Retaining Pelanggan (WS 6)`** (Start Frame ID `1043`): Portal terpadu penukaran poin (`100` & `250` poin), rating bintang `1–5` (`+5 poin`), dan pelacakan tiket pengaduan.
3. **`Alur Operasional Admin -> Owner (WS 6)`** (Start Frame ID `1186` -> `1385`): Menghubungkan operasional harian Admin/Kasir POS ke pemantauan eksekutif Owner (Bulek).

---

## 2. Sistem Identitas Visual & Palet Warna (Design Tokens)

Koleksi variabel FigCraft **`Bakpia Bulek Tokens`** (`VariableCollectionId:1`) menetapkan warna kuliner tradisional Magelang yang hangat, bersih, dan memenuhi standar aksesibilitas kontras tinggi (**WCAG AA / AAA**) agar nyaman digunakan oleh wisatawan di bawah cahaya luar ruang maupun staf kasir di toko.

| FigCraft Variable ID | Nama Token | Kode HEX | Padanan Tailwind CSS | Peruntukan UI |
| :-: | :--- | :-: | :--- | :--- |
| `VariableID:1` | `brand/primary-brown` | `#8B4513` | `bg-[#8B4513]` / `text-[#8B4513]` | Warna merek utama (Cokelat Panggang), tombol CTA primer, banner member, item sidebar aktif. |
| `VariableID:2` | `brand/terracotta-accent` | `#A0522D` | `bg-[#A0522D]` / `hover:bg-[#A0522D]` | Warna hover tombol primer, CTA sekunder/registrasi, aksen kartu grosir hajatan. |
| `VariableID:3` | `brand/primary-soft` | `#F5E6D3` | `bg-[#F5E6D3]` | Latar *chip* keranjang, *pill* pengumuman hangat, kartu paket grosir. |
| `VariableID:4` | `surface/cream-bg` | `#FDF8F2` | `bg-[#FDF8F2]` | Latar belakang utama (*page canvas*) seluruh halaman Storefront & Portal Pelanggan. |
| `VariableID:5` | `surface/cream-alt` | `#F7EFE4` | `bg-[#F7EFE4]` | Pemisah visual antar-seksi (Hero section, seksi testimoni, header tabel). |
| `VariableID:6` | `surface/card-white` | `#FFFFFF` | `bg-white` | Permukaan kartu produk, form input, modal struk digital, dan kartu KPI TailAdmin. |
| `VariableID:7` | `border/warm-subtle` | `#E6D5C3` | `border-[#E6D5C3]` | Garis tepi kartu storefront, garis pemisah (*divider*), dan *border* kolom formulir. |
| `VariableID:8` | `variant/kacang-hijau` | `#2E7D32` | `bg-[#2E7D32]` / `text-[#2E7D32]` | Badge khusus varian **Bakpia Rasa Kacang Hijau**, status stok siap, & tombol WhatsApp Admin (soft tint: `#E8F5E9`). |
| `VariableID:9` | `variant/ubi-ungu` | `#6A1B9A` | `bg-[#6A1B9A]` / `text-[#6A1B9A]` | Badge khusus varian **Bakpia Rasa Ubi Ungu**, highlight *Cross-Selling* hemat Rp3.000, & kartu reward 250 poin (soft tint: `#F3E5F5`). |
| `VariableID:10` | `text/espresso-primary` | `#2C1810` | `text-[#2C1810]` | Teks judul & isi utama storefront (rasio kontras **14.5:1 — WCAG AAA** di atas `#FDF8F2`). |
| `VariableID:11` | `text/cocoa-secondary` | `#5C4033` | `text-[#5C4033]` | Teks deskripsi komposisi, subjudul, dan label sekunder (rasio kontras **7.8:1 — WCAG AAA**). |
| `VariableID:12` | `tier/silver` | `#334155` | `text-slate-700 bg-slate-100` | Badge **Silver Member** (`0 – 299 Poin`, otomatis saat registrasi). |
| `VariableID:13` | `tier/gold` | `#92400E` | `text-amber-800 bg-amber-100` | Badge **Gold Member** (`300 – 799 Poin` atau `>= 5 Transaksi`). |
| `VariableID:14` | `tier/platinum` | `#5B21B6` | `text-violet-800 bg-violet-100` | Badge **Platinum Member** (`>= 800 Poin` atau `>= 30 Boks`, diskon 10% hajatan). |
| `VariableID:15` | `admin/tailadmin-sidebar` | `#1C2434` | `bg-[#1C2434]` | Navigasi sidebar gelap bergaya TailAdmin (kanvas isi: `#F1F5F9`, teks utama: `#0F172A`, **100% bebas atributsi TailAdmin**). |
| `VariableID:16–18` | `radius/*` & `spacing/*` | `18px` / `10px` / `64px` | `rounded-[18px]` / `rounded-[10px]` | Radius kartu utama (`18px`), radius tombol & input (`10px`), padding kontainer desktop (`64px`). |

---

## 3. Tipografi & Aturan Responsivitas Mobile-Friendly

### 3.1 Hierarki Tipografi
* **Heading Warisan Kuliner (Storefront Display & Judul Seksi):** `Playfair Display` (`Bold`, line-height `125%`) — memberikan karakter tradisional khas usaha rumahan Magelang yang autentik namun berkelas.
* **Heading Dashboard & Sub-Seksi Modern:** `Poppins` (`SemiBold` / `Bold`, line-height `135%`) — tegas dan cepat dipindai pada KPI Dashboard Pelanggan, Kasir POS, maupun Executive Dashboard Owner.
* **Teks Antarmuka, Formulir & Tabel Data:** `Inter` (`Regular 400`, `Medium 500`, `SemiBold 600`, `Bold 700`, line-height `145%`) — keterbacaan tinggi pada ukuran `12px–15px` di layar ponsel dan monitor kasir.
* **Kode Transaksi, Harga & Angka Kasir POS:** `Liberation Mono` (`Regular` / `Bold`) — penyelarasan digit vertikal yang presisi untuk nomor pesanan (`BBM-20261215-0042`), nomor tiket (`#TKT-2026-019`), kode voucher (`VCR-POIN5RB`), dan nominal rupiah (`Rp 38.000`).

### 3.2 Standar Responsif (*Mobile-First* ke Desktop)
* **Mobile (`375px – 412px`, acuan frame `A1-M` `402×856`):** Padding halaman `18px–20px`, navigasi ringkas dengan tombol akses cepat keranjang, seluruh tombol CTA menggunakan lebar penuh (`w-full`) dengan tinggi sentuh minimal **`44px`**, kartu produk tersusun `1 kolom` vertikal.
* **Tablet / Layar Kasir Toko (`768px – 1024px`):** Grid katalog `2 kolom`, sidebar TailAdmin dapat dilipat (*collapsible drawer*) agar area sentuh tombol produk Kasir POS tetap lega.
* **Desktop (`1280px – 1440px`, acuan seluruh frame utama):** Kontainer maksimum `1312px` (`padding-x: 64px`) untuk Storefront; layout `260px Sidebar Fixed + Fluid Main Workspace` untuk Panel TailAdmin (`admin` & `owner`).

---

## 4. Spesifikasi Layar Bagian A — Sisi Pelanggan (Target Progres 1 / Worksheet 5)

### 4.1 Layar 1: Halaman Beranda (`Home`) — Frame `A1` (ID `119`) & `A1-M` (ID `314`)
* **Strategi CRM:** *Acquiring* (menjawab ketiadaan media informasi resmi 24/7 & menarik pendaftaran akun baru).
* **Struktur Komponen:**
  1. **Navbar Utama (`StoreNavbar`):** Logo `BB` (`#8B4513`) + nama usaha + menu (`Beranda`, `Katalog & Lokasi`, `Pre-Order & Keranjang`, `Promo & Poin`) + indikator `Keranjang (X Boks)` + tombol `Masuk` & `Daftar (+20 Poin)`.
  2. **Hero Banner:** Tagline *"OLEH-OLEH KHAS MAGELANG SEJAK 2018 • FRESH FROM OVEN"*, judul utama serif, tombol primer **`Lihat Katalog / Pre-Order`** (`#8B4513`) & sekunder **`Daftar Member (+20 Poin)`**, metrik kepercayaan (`64 Boks Siap`, `4.9/5.0 ★`, `20 Pcs/Boks`), serta kartu indikator *real-time* status oven pagi (`Kacang Hijau: 46 Boks`, `Ubi Ungu: 18 Boks`).
  3. **Banner Promo & Bonus Member Baru:** Sorotan kontras tinggi (`#8B4513`) untuk insentif **Bonus Saldo Awal `+20 Loyalty Point`** saat registrasi dan info diskon 10% paket hajatan.
  4. **Highlight 2 Varian Unggulan:** Dua kartu utama berdampingan — **Bakpia Rasa Kacang Hijau** (badge `#2E7D32`, `Rp 38.000 / boks isi 20 pcs`, stok `46 Boks`) dan **Bakpia Rasa Ubi Ungu** (badge `#6A1B9A`, `Rp 42.000 / boks isi 20 pcs`, stok `18 Boks`, info *bundling* hemat Rp3.000).
  5. **Ringkasan Testimoni Pelanggan:** Skor rata-rata `4.9 / 5.0` beserta 3 kartu ulasan yang mewakili 3 segmen CPM (*Grosir Hajatan*, *Wisatawan*, *Retail Lokal*).
  6. **Footer Resmi (`StoreFooter`):** Alamat lengkap **Jl. Joyoningrat No.rt 06, RW.09, Karanggawang, Jumoyo, Kec. Salam, Kabupaten Magelang, Jawa Tengah 56484**, jam buka `07.30 – 20.00 WIB`, nomor WhatsApp Admin, dan ringkasan aturan *Loyalty Point*.

### 4.2 Layar 2: Halaman Katalog Produk & Lokasi — Frame `A2` (ID `361`)
* **Strategi CRM:** *Acquiring* (transparansi stok harian, daya tahan produk untuk wisatawan, & kemudahan navigasi lokasi).
* **Struktur Komponen:**
  1. **Header & Bar Filter Varian:** Indikator sinkronisasi stok dapur aktif (`Total 64 Boks Tersedia`), *filter pills* (`Semua Varian (2)`, `Bakpia Kacang Hijau`, `Bakpia Ubi Ungu`, `Paket Grosir / Hajatan >10 Boks`), serta kolom pencarian cepat.
  2. **Grid Kartu Produk Lengkap (3 Kolom):**
     * Kartu **Bakpia Rasa Kacang Hijau** (`Rp 38.000`) & **Bakpia Rasa Ubi Ungu** (`Rp 42.000`): memuat visual boks isi 20 pcs, komposisi bahan, baris spesifikasi **Isi Kemasan (`20 Pcs / Boks`)**, **Daya Tahan (`5–7 Hari Suhu Ruang / 12 Hari Vakum`)**, **Status Stok Harian Real-Time** (`Tersedia: 46 Boks` / `18 Boks`), tombol `Detail` & `+ Tambah ke Keranjang`.
     * Kartu Khusus **Layanan Pre-Order Grosir & Hajatan (`> 10 Boks`)**: menampilkan 4 keunggulan utama segmen *Protect* (diskon 10% Gold/Platinum, gratis stiker & kartu ucapan min. 20 boks, poin kelipatan Rp10.000, prioritas kuota dapur).
  3. **Seksi Lokasi & Embed Google Maps:** Bingkai peta interaktif Dusun Karanggawang (`±10 menit dari Candi Mendut & Borobudur`) dengan tombol `Buka Petunjuk Arah di Google Maps ↗`, berdampingan dengan kartu informasi alamat RT/RW, jam operasional `07.30 – 20.00 WIB`, jadwal keluar oven (`07.30` & `14.30 WIB`), dan tombol hijau **`Chat WhatsApp Admin`**.

### 4.3 Layar 3: Detail Produk + Keranjang & Checkout / Pre-Order — Frame `A3` (ID `543`)
* **Strategi CRM:** *Acquiring & Enhancing* (validasi stok otomatis & peningkatan *Average Order Value* lewat *Cross-Selling* / *Up-Selling*).
* **Struktur Komponen:**
  1. **Panel Detail Produk Pilihan:** Breadcrumb navigasi, visual varian aktif, badge stok tersedia, **detail komposisi lengkap tanpa pengawet**, *chips* daya tahan, **pemilih jumlah boks (`−  3 Boks  +`)** dengan batas maksimum stok tersedia, dan estimasi perolehan poin.
  2. **Kolom Kiri — Keranjang & Rekomendasi Otomatis:**
     * Daftar item keranjang beserta badge penanda potongan *cross-sell*.
     * **Kartu Rekomendasi Cross-Selling (`#F3E5F5` border `#6A1B9A`):** Muncul otomatis saat keranjang memuat `>= 3 boks` Kacang Hijau tanpa Ubi Ungu -> *"Tambah 1 Boks Bakpia Ubi Ungu Hemat Rp3.000!"* dengan tombol aksi satu-klik.
     * **Kartu Info Up-Selling Paket Hajatan (`#F5E6D3`):** Penawaran *upgrade* ke **Paket Hantaran 20 Boks** (gratis stiker ucapan acara) saat pesanan mendekati volume grosir (`>= 15 boks`).
  3. **Kolom Kanan — Formulir Checkout Pre-Order & Pembayaran:**
     * Pemilih Tanggal & Jam Pengambilan, Metode Penerimaan (`Ambil di Rumah Produksi`), dan Catatan / Teks Kartu Ucapan.
     * **Kotak Kode Voucher Poin / Promo:** Menampilkan saldo aktif pelanggan (`340 Poin`), kolom input kode (`VCR-POIN5RB`), dan tombol `Terapkan ✓`.
     * **Pemilih Metode Pembayaran (3 Kartu Radio):** `QRIS Toko`, `Transfer Bank`, dan `Bayar di Toko (Tunai)`.
     * Rincian kalkulasi transparan (Subtotal, Diskon Cross-Selling `-Rp3.000`, Diskon Voucher `-Rp5.000`, Total Bersih `Rp 148.000`, Estimasi `+140 Loyalty Point`) + CTA **`Konfirmasi Pesanan & Terbitkan Struk Digital →`**.

### 4.4 Layar 4: Registrasi (+20 Poin) & Login Multi-Role — Frame `A4` (ID `730`)
* **Strategi CRM:** *Acquiring* (*Lead Capture* pelanggan baru dengan insentif poin awal & gerbang RBAC 3 aktor).
* **Struktur Komponen:**
  1. **Kartu Kiri — Login Multi-Role (RBAC):** Dilengkapi indikator peran (`Pelanggan`, `Admin / Kasir POS`, `Owner (Bulek)`), kolom Email / No. WhatsApp, Kata Sandi, opsi *Ingat Sesi*, tombol `Masuk ke Dashboard →`, serta kotak penjelasan pengalihan rute otomatis per role.
  2. **Kartu Kanan — Registrasi Pelanggan Baru (Highlight `#8B4513`):** Badge emas **`★ BONUS PENDAFTARAN +20 POIN AWAL`** & **`Otomatis Tier Silver`**, input Nama Lengkap, Nomor WhatsApp Aktif (unik), Email (unik), dropdown **Kategori Kebutuhan Utama / Segmen CRM** (`Wisatawan`, `Konsumsi Keluarga`, `Grosir Hajatan`), Kata Sandi & Konfirmasi, serta tombol terakota **`Daftar Akun & Klaim +20 Loyalty Point Sekarang`**.

### 4.5 Layar 5: Dashboard Profil & Riwayat Pelanggan — Frame `A5` (ID `851`)
* **Strategi CRM:** *Enhancing* (visibilitas histori transaksi, pelacakan status pesanan, & pendorong naik tier member).
* **Struktur Komponen:**
  1. **Banner Sapaan Member & Progres Tier:** Sapaan hangat *"Sugeng Rawuh, [Nama]!"*, badge tier aktif (`Gold Member`) & segmen, masa berlaku poin 6 bulan (`15 Juni 2027`), serta *progress bar* visual menuju `Platinum VIP (24 / 30 Boks)`.
  2. **4 Kartu Ringkasan KPI Pelanggan:** `Total Pesanan Saya`, `Saldo Loyalty Point`, `Level Member Saat Ini`, dan `Tiket Keluhan / Layanan`.
  3. **Tabel Riwayat Transaksi + Status Pesanan:** Menampilkan kode pesanan monospace (`BBM-20261215-0042`), tanggal & metode bayar, rincian boks per varian, total bayar, badge poin diperoleh (`+140 Poin`), badge status warna semantik (`Pending`, `Diproses Dapur`, `Selesai ✓`, `Dibatalkan`), dan tombol **`Lihat Struk Digital`**.
  4. **Kartu / Modal Struk Digital Resmi:** Menampilkan kop Usaha Bakpia Tradisional Bulek Dusun Karanggawang, nomor struk, jadwal ambil, rincian item & diskon, total bayar, catatan poin, serta tombol `Cetak PDF` & `Kirim WA`.

---

## 5. Spesifikasi Layar Bagian B — Retaining, Admin/POS & Owner (Target Progres 2 / Worksheet 6)

### 5.1 Layar 6: Modul Retaining (Penukaran Poin, Testimoni & Pengaduan) — Frame `B6` (ID `1043`)
* **Strategi CRM:** *Retaining* (mengikat loyalitas jangka panjang melalui *reward* mandiri, apresiasi ulasan, dan kepastian solusi keluhan).
* **Struktur Komponen (3 Panel Terintegrasi):**
  1. **Header Saldo Poin & Masa Berlaku:** Menampilkan total poin aktif (`340 Poin`) beserta tanggal kedaluwarsa bergulir 6 bulan.
  2. **Panel 1 — Katalog Penukaran Loyalty Point:**
     * Kartu **`Tukar 100 Poin`** -> **Voucher Potongan Harga `Rp 5.000`**.
     * Kartu **`Tukar 250 Poin`** (sorotan `#6A1B9A`) -> **Voucher Gratis `1 Boks Bakpia (Isi 20 Pcs)`** bebas pilih Kacang Hijau / Ubi Ungu.
     * Kotak **Voucher Aktif Saya** (kode voucher + tombol `Salin`) & **Log Mutasi Poin Terakhir** (`+140`, `-100`, `+5`, `+20`).
  3. **Panel 2 — Formulir Testimoni & Rating (`+5 Poin`):** Dropdown pesanan berstatus `Selesai`, pemilih bintang interaktif `1–5` (`★ ★ ★ ★ ★`), textarea ulasan, badge **`★ Bonus Otomatis +5 Poin`**, dan tombol kirim.
  4. **Panel 3 — Layanan Pengaduan & Tiket Keluhan:** Form pembuatan tiket (`Kategori Keluhan`, `Kode Pesanan Opsional`, `Pesan Keluhan`), dilengkapi kartu **Riwayat Tiket & Balasan Resmi Admin** (`#TKT-2026-019` — status `Resolved / Selesai`).

### 5.2 Layar 7: Dashboard Admin & Modul Kasir POS Digital (TailAdmin) — Frame `B7` (ID `1186`)
* **Strategi CRM:** *Enhancing & Retaining* (digitalisasi kasir toko anti-*mismatch* stok, pemanfaatan *Single Source of Truth* pelanggan/leads, dan respon cepat keluhan).
* **Gaya Visual:** Struktur **TailAdmin Laravel** (`260px` sidebar `#1C2434` + area kerja `#F1F5F9`), **tanpa atributsi TailAdmin**, dengan aksen identitas Bakpia Bulek (`#8B4513`).
* **Struktur Komponen:**
  1. **Sidebar & Widget Status Dapur:** Navigasi 6 modul utama dengan *counter badge* (`3 Baru`, `184`, `64 Boks`, `1 Open`) serta kotak pantau cepat stok matang (`Kacang Hijau: 46 Boks`, `Ubi Ungu: 18 Boks`).
  2. **4 Kartu KPI Operasional:** `Penjualan Hari Ini (Web + POS)`, `Stok Matang Tersedia Real-Time`, `Total Leads & Member Aktif`, dan `Antrean Tiket Keluhan`.
  3. **Modul Kasir POS Digital + Popup Cross-Selling:**
     * Bar pencari/pemilih anggota member terdaftar (atau tamu umum).
     * Tombol tap cepat varian produk (`Kacang Hijau Rp38.000` & `Ubi Ungu Rp42.000`) dengan indikator sisa stok langsung.
     * **Popup Prompt Kasir — Cross-Selling Otomatis (`#FAF5FF` border `#6A1B9A`):** Muncul otomatis saat kasir menginput `>= 3 boks` Kacang Hijau untuk mengingatkan kasir menawarkan *bundling* 1 boks Ubi Ungu diskon Rp3.000 (`[+ Terapkan Bundling Ubi Ungu]` / `[Lewati]`).
     * Bar penyelesaian pembayaran (`Tunai`, `QRIS`, `Transfer`), kalkulasi uang diterima & kembalian otomatis, info tambahan poin member, serta tombol **`Selesaikan & Struk`**.
  4. **Kartu Manajemen Produk & Kuota Stok Harian:** Daftar produk aktif dengan tombol cepat `Update Stok` boks matang pagi/sore dan `+ Produk`.
  5. **Kartu Tindak Lanjut Tiket Keluhan & Kampanye Promo:** Antrean tiket `Open` dengan tombol `Balas Tiket` (otomatis mengubah status ke `Resolved`) serta ringkasan kampanye kode promo aktif (`HAJATAN10`) + tombol `+ Buat Promo`.
  6. **Tabel Manajemen Leads & Pelanggan:** Dilengkapi filter segmen, tombol **`↓ Impor CSV Leads`** (untuk memindahkan data buku rekap lama), tombol `+ Pelanggan`, tombol aksi **`Konversi Jadi Pelanggan`** pada baris prospek baru, dan tombol hijau **`Follow-Up Promo WA`**.

### 5.3 Layar 8: Executive Dashboard Owner — Bulek (TailAdmin) — Frame `B8` (ID `1385`)
* **Strategi CRM:** *Enhancing & Retaining* (pengambilan keputusan kapasitas produksi dapur & evaluasi ROI promosi berbasis data *real-time*).
* **Struktur Komponen:**
  1. **Topbar Eksekutif:** Sapaan *"Sugeng Rawuh, Bulek — Executive Dashboard Analitik e-CRM"*, pemilih rentang periode (`Harian / Mingguan / Bulanan`), serta tombol **`↓ Ekspor PDF`** dan **`↓ Ekspor Excel`**.
  2. **4 Kartu KPI Eksekutif:** `Total Omzet Bulan Ini (Rp 48.750.000 | +18.4%)`, `Total Boks Bakpia Terjual (1.250 Boks)`, `Akuisisi & Retensi Pelanggan (36.4% Repeat Order)`, dan `Skor Kepuasan & Keluhan (4.92 / 5.0 ★)`.
  3. **Grafik Batang Tren Penjualan Harian & Bulanan:** Visualisasi pertumbuhan omzet 6 bulan terakhir (`Jul` s.d. `Des ★ 48.7 Jt`) dengan *toggle* tampilan `Harian` / `Bulanan`.
  4. **Pie / Donut Chart Proporsi Varian Rasa Terlaris:** Diagram lingkaran *donut* presisi yang membandingkan **Bakpia Kacang Hijau `58%` (`725 Boks` • `#2E7D32`)** terhadap **Bakpia Ubi Ungu `42%` (`525 Boks` • `#6A1B9A`)**, dilengkapi kotak *Insight Keputusan Produksi* otomatis.
  5. **Kartu Portofolio Segmen CPM & Distribusi Tier:** Kontribusi nyata 3 segmen pelanggan (`Grosir Hajatan 50%`, `Wisatawan 35%`, `Retail Lokal 15%`) beserta jumlah member per tier (`Silver: 112`, `Gold: 54`, `Platinum: 18`).
  6. **Tabel Evaluasi Performa Kampanye Promo:** Menampilkan metrik pengiriman kampanye (`Terkirim`, `Dibuka/Opened`), rasio `Konversi Order`, dan kontribusi `Omzet` rupiah per kampanye.

---

## 6. Diagram Alur Layar Terpadu (End-to-End Screen Flow)

```mermaid
flowchart LR
    subgraph Publik_dan_Pelanggan["Bagian A & B6 — Portal Pelanggan"]
        A1["A1 / A1-M: Beranda"] --> A2["A2: Katalog & Lokasi Maps"]
        A2 --> A3["A3: Detail, Keranjang & Cross-Selling"]
        A1 --> A4["A4: Login Multi-Role & Daftar (+20 Poin)"]
        A3 --> A4
        A3 --> A5["A5: Dashboard Profil, Riwayat & Struk Digital"]
        A4 --> A5
        A5 --> B6["B6: Tukar Poin (100/250), Testimoni (+5) & Tiket Keluhan"]
    end

    subgraph Internal_TailAdmin["Bagian B7 & B8 — Panel Internal TailAdmin"]
        B7["B7: Dashboard Admin, Kasir POS, Stok, Leads CSV & Keluhan"]
        B8["B8: Executive Dashboard Owner (Bulek) & Ekspor Laporan"]
    end

    A4 -->|"Role: admin"| B7
    A4 -->|"Role: owner"| B8
    A3 -.->|"Notifikasi Pre-Order & Potong Stok"| B7
    B6 -.->|"Tiket Keluhan & Ulasan Baru"| B7
    B7 ==>|"Agregasi Omzet, Varian & Retensi Real-Time"| B8
```

---

## 7. Daftar Berkas Output Desain yang Tersedia di Repositori

1. **Dokumen Sumber Native FigCraft:** `designs/ecrm_bakpia_bulek_magelang.figcraft`
2. **Design Tokens (JSON & CSS Tailwind):**
   * `designs/tokens/bakpia_bulek.variables.json`
   * `designs/tokens/bakpia_bulek_theme.css`
3. **Ekspor PNG Resolusi Penuh (`designs/exports/`):**
   * `DS-01 - Design System & Komponen Inti.png`
   * `A1 - Beranda (Home) [Desktop 1440].png`
   * `A1-M - Beranda (Responsive Mobile 402x874).png`
   * `A2 - Katalog Produk & Lokasi [Desktop 1440].png`
   * `A3 - Detail Produk, Keranjang & Checkout Pre-Order [Desktop 1440].png`
   * `A4 - Registrasi (+20 Poin) & Login Multi-Role [Desktop 1440].png`
   * `A5 - Dashboard Profil & Riwayat Pelanggan [Desktop 1440].png`
   * `B6 - Retaining_ Penukaran Poin, Testimoni & Tiket Keluhan [Desktop 1440].png`
   * `B7 - Dashboard Admin, Leads, Stok & Kasir POS (TailAdmin) [Desktop 1440].png`
   * `B8 - Executive Dashboard Owner Bulek (TailAdmin) [Desktop 1440].png`
   * `Canvas_Page1_BagianA_WS5.png` & `Canvas_Page2_BagianB_WS6.png`


---

## 8. Referensi Porting Prototipe Google AI Studio (`bakpia-tradisional-bulek-magelang-—-e-crm.zip`) ke Laravel Blade + Tailwind CSS

Selain rancangan FigCraft di atas, proyek ini dilengkapi prototipe interaktif dari Google AI Studio sebagai acuan langsung implementasi **Blade + Tailwind CSS** dan aturan bisnis JavaScript (`crmRules.ts`) yang dipindahkan ke backend Laravel (`LoyaltyService`, `CheckoutService`, Controller, & Seeder).

### 8.1 Aset Gambar Produk (`public/images/products/`)
Keempat gambar produk dari `src/assets/images/` di dalam arsip ZIP telah diekstrak ke `public/images/products/`:
1. `hero_bakpia_magelang_1797351194363.jpg` — Foto hero banner bakpia panggang hangat khas Magelang.
2. `bakpia_kacang_hijau_1797351194069.jpg` — Foto produk **Bakpia Rasa Kacang Hijau** (20 pcs/boks).
3. `bakpia_ubi_ungu_1797351197139.jpg` — Foto produk **Bakpia Rasa Ubi Ungu** (20 pcs/boks).
4. `bakpia_paket_hajatan_1797351196500.jpg` — Foto produk **Paket Kombinasi Hajatan / Oleh-Oleh**.

### 8.2 Palet Warna & Tipografi Prototipe AI Studio (`src/index.css` & `index.html`)
* **Font Stack:**
  * `--font-display`: `"Fraunces", Georgia, serif` (judul hero, heading seksi storefront, nama struk).
  * `--font-sans`: `"Plus Jakarta Sans", system-ui, sans-serif` (teks UI, form, tabel).
  * `--font-mono`: `"JetBrains Mono", ui-monospace, monospace` (`tabular-nums` untuk kode pesanan, harga rupiah, & angka POS).
* **Token Warna Tailwind v4 (`@theme`):**
  * `--color-brand-primary`: `#8B4513` (tombol CTA utama, aksen merek)
  * `--color-brand-secondary`: `#A0522D` (hover/sekunder)
  * `--color-brand-dark`: `#5C2D0C` (teks aksen gelap)
  * `--color-brand-cream`: `#FDF8F2` (latar kanvas storefront, teks `#2C1E16`, teks sekunder `#5C4638`)
  * `--color-brand-surface`: `#F7EFE5` (kartu permukaan lembut, hover state, divider `#D8C5B2` / `#E5D5C5`)
  * `--color-variant-mung`: `#2E7D32` (badge & aksen **Kacang Hijau**)
  * `--color-variant-purple`: `#6A1B9A` (badge & aksen **Ubi Ungu** & promo *cross-selling*)

### 8.3 Pemetaan Komponen TSX ke Laravel Blade Views
| Komponen TSX AI Studio | Target Blade View / Layout Laravel | Elemen UI & Fitur Kunci |
| :--- | :--- | :--- |
| `App.tsx` (Shell Storefront) | `resources/views/layouts/storefront.blade.php` | Sticky navbar responsif (`Beranda`, `Katalog & Lokasi`, `Keranjang`, `Portal Member`), badge jumlah boks keranjang, dropdown akun / demo role switcher, toast notifikasi, footer Dusun Karanggawang. |
| `HomeView.tsx` | `resources/views/storefront/home.blade.php` | Split Hero Banner (tag `Sejak 2018`, CTA `Lihat Katalog & Pre-Order` & `Daftar Member (+20 Poin)`), grid produk unggulan, banner promo aktif, 3 testimoni pelanggan, serta form *Lead Capture* cepat di beranda. |
| `CatalogView.tsx` | `resources/views/storefront/catalog.blade.php` | Filter varian (`all`, `kacang_hijau`, `ubi_ungu`, `paket_hajatan`), pencarian produk, kartu produk dengan indikator stok harian & daya tahan, modal detail komposisi + stepper jumlah boks, serta kartu lokasi Google Maps & jam buka `07.30–20.00 WIB`. |
| `CartCheckoutView.tsx` | `resources/views/storefront/cart.blade.php` | Daftar item keranjang + stepper qty, kotak rekomendasi dinamis **Cross-Selling** (hemat Rp3.000) & **Up-Selling** (Paket Hantaran 20 Boks), input kode promo/voucher, ringkasan diskon tier Platinum 10%, pilihan metode bayar (`Transfer Bank`, `QRIS`, `Bayar di Toko`) & tanggal ambil. |
| `AuthView.tsx` | `resources/views/auth/login.blade.php` & `register.blade.php` | Form tab Masuk & Daftar (`+20 Poin` otomatis), pilihan segmen pelanggan saat daftar, validasi email & No. WA Indonesia unik, serta tombol pintas demo multi-role untuk pengujian. |
| `MemberPortalView.tsx` | `resources/views/member/dashboard.blade.php` | Header profil + badge tier (`Silver`/`Gold`/`Platinum`), saldo poin & `points_expired_at`, 4 tab (`Riwayat Pesanan`, `Tukar Poin & Voucher`, `Beri Testimoni (+5 Poin)`, `Pengaduan / Tiket`). |
| `ReceiptModal.tsx` | `resources/views/components/receipt-modal.blade.php` | Struk digital resmi `Bakpia Tradisional Bulek` (`order_code` monospace, tanggal, kanal, rincian item, rincian diskon, poin diperoleh, tombol Salin Kode & Cetak `window.print()`). |
| `AdminDashboardView.tsx` | `resources/views/layouts/admin.blade.php` + `resources/views/admin/*` | Layout **TailAdmin Laravel** (sidebar `#1C2434`, kanvas `#F1F5F9`, bersih tanpa atributsi TailAdmin) dengan 6 seksi: `Kasir POS`, `Pesanan Online`, `Leads & Pelanggan (Impor CSV)`, `Produk & Stok`, `Tiket Keluhan`, `Promo & Kampanye`. |
| `OwnerDashboardView.tsx` | `resources/views/owner/dashboard.blade.php` | Layout **TailAdmin Laravel** dengan filter periode (`7 Hari`, `30 Hari`, `Semua`), 4 KPI eksekutif, grafik tren pendapatan/boks, komposisi varian Kacang Hijau vs Ubi Ungu, skor kepuasan & resolusi keluhan, serta tombol Ekspor CSV/Cetak. |

### 8.4 Ringkasan Aturan Bisnis dari `src/utils/crmRules.ts`
* **Bonus Registrasi:** `+20 poin`, tier awal `silver`, masa berlaku `180 hari` (`6 bulan`).
* **Poin Transaksi:** `floor(total_amount / 10000) * 10` (kelipatan Rp10.000 = +10 poin).
* **Bonus Testimoni:** `+5 poin` (1x per pesanan berstatus `selesai`).
* **Evaluasi Tier:** `Platinum` (`>= 800 poin` ATAU `>= 30 boks` selesai), `Gold` (`>= 300 poin` ATAU `>= 5 transaksi selesai`), `Silver` (default).
* **Diskon Tier:** Member `Platinum` (dan `Gold` sesuai PRD) mendapat diskon `10%` untuk pesanan `> 10 boks`.
* **Cross-Selling:** Jika keranjang memiliki `>= 3 boks` Kacang Hijau dan `0` Ubi Ungu -> tawarkan tambah `1 boks` Ubi Ungu dengan potongan `Rp3.000`.
* **Up-Selling:** Jika total keranjang `>= 15 boks` -> tawarkan upgrade ke **Paket Hantaran Premium 20 Boks** (gratis stiker ucapan acara).
* **Katalog Tukar Poin:** `100 poin` = Voucher Diskon `Rp5.000` (min. belanja Rp20.000); `250 poin` = Voucher Gratis `1 Boks` Bakpia.
