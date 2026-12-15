# Project Rules — Website e-CRM Usaha Bakpia Tradisional Bulek Magelang

Dokumen ini berisi **aturan wajib pengembangan (Engineering & Business Guardrails)** yang HARUS dibaca dan dipatuhi pada setiap sesi pengembangan (Tahap 1 s.d. Tahap 6). Setiap kode, migrasi database, logika bisnis, dan antarmuka pengguna wajib selaras dengan aturan di bawah ini serta `docs/PRD.md`.

---

## 1. Aturan Tech Stack & Kompatibilitas Environment (KRITIS)

1. **Kompatibilitas PHP 8.2 (WAJIB):**
   * Environment lokal menggunakan **PHP 8.2.12** (`C:\xampp\php\php.exe`).
   * Gunakan **Laravel 11.x** (`laravel/framework: ^11.0`) atau Laravel 10.x yang mendukung penuh PHP 8.2.
   * **DILARANG KERAS** menginstal Laravel 12+ atau package Composer apa pun yang mensyaratkan `PHP >= 8.3` atau `PHP >= 8.4`.
   * Pastikan konfigurasi `"platform": { "php": "8.2.12" }` atau constraint `"php": "^8.2"` terjaga di `composer.json` agar Composer selalu memilih versi dependensi yang 100% kompatibel dengan PHP 8.2.
2. **Database MySQL (`ecrm_bakpia_bulek`):**
   * Gunakan **MySQL / MariaDB** (XAMPP port `3306`) sebagai basis data utama — **bukan SQLite**.
   * Nama database wajib: **`ecrm_bakpia_bulek`**.
   * Konfigurasi `.env` standar lokal:
     ```env
     APP_NAME="e-CRM Bakpia Bulek Magelang"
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
     ```
   * Skema database minimal memuat **8 tabel relasional inti** sesuai `docs/PRD.md` (`users`, `products`, `promos`, `orders`, `order_items`, `testimonials`, `complaints`, `point_histories`) dengan *foreign key constraints* yang rapi.
3. **Frontend & Styling:**
   * Gunakan **Laravel Blade** + **Tailwind CSS** (melalui Vite) + Alpine.js ringan bila diperlukan untuk interaktivitas UI (dropdown, modal, notifikasi keranjang).
   * *Catatan eksekusi terminal Windows PowerShell lokal:* Gunakan `npm.cmd` (misal `npm.cmd install`, `npm.cmd run build`) apabila pemanggilan `npm` (`npm.ps1`) terhalang *PowerShell ExecutionPolicy*.
4. **Panel Admin & Owner — TailAdmin Laravel (Tanpa Atributsi):**
   * Untuk seluruh halaman dashboard internal (`admin` dan `owner`), gunakan tata letak, pola komponen UI (sidebar, topbar, KPI cards, tabel data, badge status, grafik ApexCharts/Chart.js), dan gaya desain **TailAdmin Laravel** versi *open-source* (lisensi MIT).
   * **WAJIB BERSIH TANPA ATRIBUTSI KE PENGGUNA AKHIR:** Dilarang menampilkan logo TailAdmin, teks *"Designed by TailAdmin"*, tautan eksternal ke TailAdmin, maupun *credit/watermark* template di header, sidebar, login, atau footer. Seluruh identitas visual internal harus menampilkan merek **Bakpia Tradisional Bulek Magelang**.

---

## 2. Konsistensi Identitas & Aturan Bisnis UMKM

1. **Profil Resmi Usaha:**
   * **Nama Usaha:** Usaha Bakpia Tradisional Bulek Magelang (berdiri sejak tahun **2018**).
   * **Lokasi Rumah Produksi & Toko:** **Jl. Joyoningrat No.rt 06, RW.09, Karanggawang, Jumoyo, Kec. Salam, Kabupaten Magelang, Jawa Tengah 56484** (±10 menit dari kawasan Candi Mendut & Borobudur).
   * **Jam Operasional:** Setiap hari pukul **`07.30 – 20.00 WIB`**.
2. **Produk Utama (Kemasan Boks Isi 20 Pcs):**
   * Fokus katalog utama pada dua varian khas unggulan (masing-masing **boks isi 20 pcs**):
     1. **Bakpia Rasa Kacang Hijau** — Isian kacang hijau kupas lembut klasik khas panggangan oven tradisional (`box_content = 20`, harga acuan seeder: **`Rp38.000`**).
     2. **Bakpia Rasa Ubi Ungu** — Isian ubi ungu lokal pilihan tanpa pemanis buatan dengan rasa manis pulen alami (`box_content = 20`, harga acuan seeder: **`Rp42.000`**).
   * Admin tetap dapat memperbarui harga, stok harian, foto, atau menambah paket/varian melalui CRUD Produk, tetapi *seeder* dan narasi utama wajib menonjolkan kedua produk inti di atas.
3. **Segmentasi Pelanggan (Customer Portfolio Management):**
   * Nilai kolom `segment` pada pelanggan mengacu pada tiga segmen analisis CRM:
     * `grosir_hajatan` — Pelanggan Grosir / Pemesan Hajatan (`> 10 boks`, kontribusi ±50%, strategi *Protect*).
     * `wisatawan` — Wisatawan / Pembeli Oleh-Oleh (`2–5 boks`, kontribusi ±35%, strategi *Enhance*).
     * `retail_lokal` — Pelanggan Retail Lokal / Konsumsi Harian (`1–2 boks`, kontribusi ±15%, strategi *Start & Win Back*).
4. **Aturan Otomatis Cross-Selling & Up-Selling (*Enhancing*):**
   * **Cross-Selling:** Apabila di keranjang terdapat **`>= 3 boks` Bakpia Rasa Kacang Hijau** dan **belum ada Bakpia Rasa Ubi Ungu**, tampilkan rekomendasi *bundling* satu-klik: *"Tambah 1 Boks Bakpia Ubi Ungu dengan potongan harga Rp3.000!"*.
   * **Up-Selling:** Apabila jumlah pesanan mencapai **`>= 15 boks`** (dan `< 20 boks`), tampilkan penawaran *upgrade* ke **Paket Hantaran Premium 20 Boks** (gratis stiker & kartu ucapan acara hajatan/arisan/syukuran).

---

## 3. Aturan Program Loyalitas (*Loyalty Point* — Single Source of Truth)

> **PENTING:** Abaikan rumus lama pada dokumen UTS (`1 poin / Rp10.000`). Seluruh kode aplikasi WAJIB menerapkan rumus standar terpadu **Worksheet 3, Worksheet 4, dan PRD v1.0** berikut:

1. **Perolehan Poin (`earn`):**
   * **Daftar Akun Baru:** Otomatis memperoleh **`+20 poin`** saat registrasi pelanggan berhasil.
   * **Transaksi Pembelian:** Setiap kelipatan belanja bersih **`Rp10.000`** memperoleh **`+10 poin`** (rumus: `floor(total_price / 10000) * 10`; contoh: belanja `Rp38.000` menghasilkan `+30 poin`, belanja `Rp80.000` menghasilkan `+80 poin`).
   * **Ulasan / Testimoni:** Mengisi rating bintang (`1–5`) & ulasan setelah pesanan berstatus `selesai` memperoleh **`+5 poin`** (maksimal 1 kali klaim ulasan per `order_id`).
2. **Tingkatan Member (`level_member`):**
   * **`Silver`:** Akumulasi poin `0 – 299` (otomatis diberikan saat registrasi).
   * **`Gold`:** Akumulasi poin `300 – 799` **ATAU** memiliki minimal **`>= 5` transaksi selesai**.
   * **`Platinum`:** Akumulasi poin `>= 800` **ATAU** total akumulasi pembelian **`>= 30` boks** pada transaksi selesai.
     * *Benefit Khusus Gold & Platinum:* Diskon khusus **10%** untuk pemesanan paket hajatan (`> 10 boks`) serta prioritas jadwal produksi harian.
   * *Catatan Evaluasi Tier:* Evaluasi kenaikan tier dilakukan secara otomatis setiap terjadi penambahan poin atau penyelesaian pesanan (menggunakan akumulasi poin perolehan / histori transaksi sehingga penukaran poin *reward* tidak menurunkan tier yang sudah dicapai, atau mengikuti fungsi helper terpusat `LoyaltyService`).
3. **Penukaran Poin (*Reward* — `redeem`):**
   * **`100 poin`** = Voucher potongan harga **`Rp5.000`**.
   * **`250 poin`** = Voucher **Gratis 1 Boks** Bakpia (senilai 1 boks Kacang Hijau atau Ubi Ungu, isi 20 pcs).
4. **Masa Berlaku Poin (`points_expired_at`):**
   * Poin berlaku selama **6 bulan (180 hari)** terhitung sejak registrasi atau transaksi selesai terakhir.
   * Setiap kali pelanggan menyelesaikan minimal 1 transaksi baru sebelum poin kedaluwarsa, `points_expired_at` diperpanjang otomatis menjadi `now()->addMonths(6)`.
   * Setiap perubahan saldo poin (`+20`, `+10/Rp10rb`, `+5`, penukaran `-100`/`-250`, maupun kedaluwarsa) **wajib** tercatat di tabel `point_histories`.

---

## 4. Role Akses & Keamanan (RBAC)

1. **Tiga Role Pengguna (`users.role`):**
   * `pelanggan` — Mengakses halaman publik, keranjang, checkout *pre-order*, dashboard profil pelanggan, riwayat transaksi, tukar poin, testimoni, dan tiket pengaduan milik sendiri.
   * `admin` — Mengakses Panel Admin (TailAdmin): Dashboard operasional, Kasir POS, verifikasi pesanan online, CRUD produk & stok harian, CRUD pelanggan & *leads*, CRUD promo/kampanye, serta menanggapi pengaduan & memoderasi testimoni.
   * `owner` — Mengakses Panel Owner (TailAdmin): Dashboard Executive (KPI omzet, boks terjual, pertumbuhan pelanggan, grafik perbandingan Kacang Hijau vs Ubi Ungu, status keluhan) serta halaman laporan periodik & ekspor laporan.
2. **Keamanan, Pemisahan Portal & Integritas Data:**
   * **Pemisahan Ketat Area Publik vs Area Internal:**
     * **Area Publik & Member (`layouts/public.blade.php`):** Mencakup `/`, `/katalog`, `/produk/{slug}`, `/keranjang`, `/checkout`, `/login`, `/register`, serta `/member/*` (`/member/dashboard`, `/member/poin`, `/member/testimoni`, `/member/pengaduan`). Navbar & footer publik **dilarang keras** menampilkan tautan ke Panel Admin, Dashboard Owner, maupun *Role Switcher*.
     * **Area Internal Staf & Owner (`layouts/internal.blade.php`):** Menggunakan gerbang login terpisah di `/staff/login` (tanpa link registrasi umum; tombol demo hanya tampil saat `APP_ENV=local`) dengan rute `/admin/*` (`role:admin`) dan `/owner/*` (`role:owner`), tombol *"Lihat Website Publik"* (tab baru), serta logout yang kembali ke `/staff/login`.
   * Gunakan middleware RBAC khusus (`role:pelanggan`, `role:admin`, `role:owner`) pada `routes/web.php` dan `redirectGuestsTo` pada `bootstrap/app.php`. Pelanggan yang mencoba mengakses URL `/admin/*` atau `/owner/*` ditolak dan diarahkan ke `/member/dashboard`; tamu diarahkan ke `/staff/login` (untuk rute internal) atau `/login` (untuk rute member).
   * Seluruh kata sandi wajib di-*hash* (`Hash::make()`), seluruh form wajib menyertakan `@csrf`, dan validasi input wajib dilakukan di sisi server (*Form Request* / `$request->validate()`).
   * Seluruh proses tulis multi-tabel (registrasi + bonus poin, checkout pesanan + potong stok, update pesanan selesai + tambah poin, penukaran poin + buat voucher) **wajib** dibungkus `DB::transaction()`.

---

## 5. Standar Antarmuka (UI/UX), Bahasa & Dokumentasi Akademik

1. **Bahasa Antarmuka (100% Bahasa Indonesia Ramah UMKM):**
   * Seluruh teks navigasi, tombol, label formulir, *placeholder*, badge status, notifikasi sukses, dan pesan validasi error **WAJIB menggunakan Bahasa Indonesia** yang sopan, hangat, jelas, dan mudah dimengerti oleh staf UMKM maupun pelanggan dari berbagai kalangan.
   * Gunakan format rupiah Indonesia (`Rp38.000` atau `Rp 38.000`, pemisah ribuan titik) dan penanggalan format Indonesia (`15 Desember 2026`).
2. **Estetika Visual:**
   * **Storefront Pelanggan:** Nuansa kuliner tradisional Magelang yang hangat, bersih, dan menggugah selera — perpaduan warna Amber/Cokelat panggang (`amber-700`/`amber-800`), aksen Ungu lembut Ubi Ungu (`purple-700`), dan latar terang (`amber-50`/`stone-50`), responsif di layar HP maupun desktop.
   * **Panel Admin & Owner:** Tampilan dashboard bersih bergaya TailAdmin Laravel dengan kontras teks yang jelas dan pengoperasian cepat untuk kasir toko.
3. **Disiplin Pelacakan Progres & Keterkaitan Strategi CRM:**
   * Setiap kali menyelesaikan satu sub-fitur atau tahap pengembangan, agen wajib memperbarui status checklist dan persentase pada `docs/progress.md`.
   * Setiap halaman utama harus memiliki keterkaitan yang jelas dengan pilar strategi CRM (**Acquiring**, **Enhancing**, atau **Retaining**) agar siap didokumentasikan langsung ke laporan **Worksheet 5** dan **Worksheet 6**.
