# Dokumentasi Pengujian Black Box Testing
## Website e-CRM Usaha Bakpia Tradisional Bulek Magelang

* **Tanggal Pengujian:** 17 Desember 2026
* **Lingkungan Uji:** Laravel 11.x (`PHP 8.2.12`), MySQL/MariaDB (`ecrm_bakpia_bulek`), Vite Build Production
* **Hasil Eksekusi Automated Feature Test (`php artisan test`):** `15 passed (224 assertions)` — **100% Lolos**

---

## 1. Skenario Pengujian Sisi Publik & Pelanggan (`pelanggan`)

| No | Modul / Fitur | Skenario Uji | Input | Hasil Diharapkan | Hasil Aktual | Status |
| :-: | :--- | :--- | :--- | :--- | :--- | :---: |
| 1 | **Beranda & Lead Capture** (`Home`) | Akses halaman beranda & kirim form *Minta Info / Pesan Hajatan* | Nama: `Budi Santoso`, No. WA: `081299887766`, Segmen: `grosir_hajatan`, Catatan: `Butuh 30 boks` | Halaman tampil HTTP 200 dengan produk unggulan & testimoni; data prospek tersimpan di tabel `leads` berstatus `new` dengan pesan sukses. | Tampil HTTP 200; baris baru tersimpan di tabel `leads` (`first_name = Budi`, `status = new`). | **Valid** |
| 2 | **Katalog & Lokasi** (`Catalog`) | Filter varian *Ubi Ungu* & buka detail produk *Kacang Hijau* | Query `?varian=ubi_ungu` dan akses `/produk/bakpia-rasa-kacang-hijau` | Filter hanya menampilkan Bakpia Rasa Ubi Ungu; halaman detail menampilkan komposisi, daya tahan, stok harian, dan tombol pesan. | Filter menampilkan produk sesuai varian; embed Google Maps & detail produk tampil lengkap. | **Valid** |
| 3 | **Registrasi Member Baru** (`Auth`) | Pendaftaran pelanggan baru dengan data valid | Nama: `Test Member Baru`, Email: `member.baru@example.com`, WA: `081234509876`, Sandi: `rahasia123` | Akun tersimpan dengan password ter-hash `bcrypt`, role `pelanggan`, tier `silver`, saldo `+20 poin`, dan tercatat di `point_transactions` (`earn_register`). | Akun aktif dengan `points = 20`, `level_member = silver`, dan mutasi `+20` tercatat. | **Valid** |
| 4 | **Registrasi Duplikat (Edge Case)** | Mendaftar ulang menggunakan email & No. WA yang sudah terdaftar | Email: `member.baru@example.com`, WA: `081234509876` | Sistem menolak registrasi dan menampilkan pesan validasi error Bahasa Indonesia pada kolom email dan No. WA. | Redirect kembali dengan validation error pada `email` dan `phone`; akun duplikat tidak terbuat. | **Valid** |
| 5 | **Validasi Stok Keranjang (Edge Case)** | Menambahkan jumlah boks melebihi `stock_daily` ke keranjang | `product_id = Kacang Hijau`, `quantity = stock_daily + 5` | Sistem menolak penambahan dan menampilkan pesan error sisa stok tersedia. | Penambahan ditolak dengan pesan error *"Stok Bakpia Rasa Kacang Hijau tidak mencukupi..."*. | **Valid** |
| 6 | **Cross-Selling & Kode Promo** (`Cart`) | Tambah 3 boks Kacang Hijau, klik penawaran *Cross-Selling* Ubi Ungu, lalu terapkan kode promo `BULEK10` | `3x Kacang Hijau` + `1x Ubi Ungu (Cross-Sell)` + Kode `BULEK10` | Muncul banner rekomendasi hemat Rp3.000; subtotal Rp156.000 dikurangi diskon cross-sell Rp3.000 + promo 10% Rp15.600 = total Rp137.400 (+130 poin). | Perhitungan diskon dan poin akurat; struk digital `BBM-*` diterbitkan. | **Valid** |
| 7 | **Checkout & Potong Stok Atomik** (`Checkout`) | Konfirmasi pesanan Pre-Order Online | Metode: `QRIS`, Tanggal ambil: besok | Pesanan tersimpan di `orders` & `order_items`, `stock_daily` berkurang (`-3` KH, `-1` UU), status pembayaran `pending`, dan struk digital tampil. Poin +130 dikreditkan setelah QRIS terkonfirmasi. | Stok berkurang di MySQL; QR simulasi tampil di struk; sesudah konfirmasi status menjadi `paid` dan poin bertambah tepat sekali. | **Valid** |
| 8 | **Penukaran Poin & Voucher Checkout** (`Retaining`) | Tukar `100 poin` menjadi Voucher Rp5.000, lalu pakai kode voucher saat Checkout | Klik *Tukar 100 Poin*, lalu input kode `VCR-5K-SARI01` di Keranjang (`1x Kacang Hijau`) | Saldo berkurang 100 poin, voucher aktif terbit; saat checkout Rp38.000 terpotong Rp5.000 menjadi Rp33.000. | Saldo berkurang tepat 100; total checkout Rp33.000 tercatat di `orders`. | **Valid** |
| 9 | **Penukaran Poin Kurang (Edge Case)** | Mencoba menukar `250 poin` saat saldo tersisa `140 poin` | Klik *Tukar 250 Poin* dengan saldo `140` | Sistem menolak penukaran dengan pesan *"Saldo poin Anda belum mencukupi..."*. | Penukaran ditolak, saldo tetap `140 poin`, tidak ada voucher terbuat. | **Valid** |
| 10 | **Testimoni (+5 Poin) & Pengaduan** (`Retaining`) | Kirim ulasan rating 5 bintang pada pesanan `selesai` (lalu coba ulas ulang) & kirim tiket keluhan | Order `selesai`, Rating `5`, Komentar; lalu Tiket kategori `Pelayanan Toko` | Ulasan pertama menambah `+5 poin` dan tersimpan di `testimonials`; ulasan kedua pada order sama ditolak; tiket keluhan terbit dengan kode `TKT-*`. | Poin bertambah `+5`, duplikat ulasan ditolak, tiket keluhan tersimpan berstatus `open`. | **Valid** |

---

## 2. Skenario Pengujian Sisi Admin / Kasir (`admin`)

| No | Modul / Fitur | Skenario Uji | Input | Hasil Diharapkan | Hasil Aktual | Status |
| :-: | :--- | :--- | :--- | :--- | :--- | :---: |
| 11 | **Kasir POS — Bayar Kurang (Edge Case)** | Transaksi tunai di POS dengan uang diterima lebih kecil dari total | `3x KH + 1x UU` (Total Rp153.000), Tunai: `Rp50.000` | Sistem menolak transaksi POS dan menampilkan peringatan nominal tunai kurang. | Transaksi ditolak dengan pesan error; stok dan tabel `orders` tidak berubah. | **Valid** |
| 12 | **Kasir POS — Stok Kurang (Edge Case)** | Menginput jumlah boks di POS melebihi stok tersedia | `quantity = stock_daily + 10` | Sistem menolak transaksi POS dan menjaga integritas stok MySQL. | Transaksi ditolak dengan pesan error stok tidak mencukupi. | **Valid** |
| 13 | **Kasir POS — Sukses & Cross-Sell** (`POS`) | Transaksi POS memilih Member `Ani`, `3x KH + 1x UU` (Cross-Sell), tunai Rp200.000 | `3x KH`, `1x UU`, Cross-Sell aktif, Bayar: `Rp200.000` | Order `POS-*` tersimpan berstatus `selesai`, stok berkurang, poin Ani bertambah `+150`, dan link Struk Digital tersedia. | Stok berkurang sesuai qty, poin Ani bertambah `+150`, kode struk `POS-*` terbit. | **Valid** |
| 14 | **Verifikasi Pre-Order & Update Stok** (`Admin`) | Mengubah status pesanan `pending` -> `diproses` dan update `stock_daily` | Status: `diproses`; Stok Kacang Hijau: `55` | Status pesanan dan kuota stok harian langsung terbarui di MySQL. | Status pesanan menjadi `diproses` dan `stock_daily = 55`. | **Valid** |
| 15 | **Impor CSV Leads & Konversi Member** (`Leads`) | Impor baris CSV leads baru dan klik *Konversi Jadi Pelanggan* | CSV: `Wawan,Setiawan,Arisan Mungkid,wawan.csv@example.com,081355667788,Magelang` | Lead baru masuk ke `leads`; setelah dikonversi, status lead menjadi `converted` dan akun pelanggan baru aktif dengan `+20 poin`. | Lead tersimpan lalu terkonversi ke tabel `users` dengan `points = 20`. | **Valid** |
| 16 | **Balas Keluhan & Kampanye Promo** (`Admin`) | Admin membalas tiket keluhan `open` dan membuat + simulasi kirim kampanye `WEEKEND20` | Balasan resmi Admin; Promo `WEEKEND20` (15%) -> klik *Simulasi Kirim* | Tiket keluhan berubah menjadi `selesai` dengan `admin_response`; metrik `delivered_count`, `opened_count`, `clicked_count` bertambah. | Status tiket menjadi `selesai`; metrik kampanye `WEEKEND20` bertambah di MySQL. | **Valid** |

---

## 3. Skenario Pengujian Owner & Keamanan RBAC (`owner` & Lintas Role)

| No | Modul / Fitur | Skenario Uji | Input | Hasil Diharapkan | Hasil Aktual | Status |
| :-: | :--- | :--- | :--- | :--- | :--- | :---: |
| 17 | **Executive Dashboard & Ekspor** (`Owner`) | Owner membuka `/owner/dashboard`, `/owner/laporan` (PDF), dan `/owner/export/csv` | Login sebagai `owner@bakpiabulek.id` | Seluruh KPI, grafik Chart.js, halaman cetak PDF, dan unduhan file `text/csv` berjalan sukses (HTTP 200). | Semua halaman HTTP 200 dan header `Content-Type: text/csv` valid. | **Valid** |
| 18 | **Proteksi RBAC Lintas Role (Edge Case)** | Guest, Pelanggan, Admin, & Owner mencoba mengakses rute di luar hak aksesnya | Guest -> `/member`, `/checkout`, `/admin/dashboard`, `/owner/dashboard`; Pelanggan -> `/admin/dashboard`; Admin -> `/owner/dashboard`; Owner -> `/admin/dashboard` | Guest diarahkan ke `/login` dengan pemberitahuan dan tujuan kembali; admin dan owner hanya dapat membuka area perannya. | Checkout member guest dialihkan ke `/login`; admin dan owner ditolak pada panel yang bukan haknya. | **Valid** |


---

## 4. Verifikasi Revisi Prioritas Dosen Worksheet 6

| No | Area | Skenario Uji | Hasil Aktual | Status |
| :-: | :--- | :--- | :--- | :---: |
| 19 | **Daftar Ulasan Publik** | Buka /ulasan, navigasi dari Beranda/Detail Produk, lalu akses portal tulis ulasan tanpa login | Ulasan disetujui tampil publik; halaman menulis ulasan meminta login dan mengembalikan pelanggan ke /member/testimoni. | **Valid** |
| 20 | **Konfirmasi QRIS Idempoten** | Buat pesanan QRIS, konfirmasi pembayaran dua kali | Status berubah pending → paid, paid_at tercatat, poin transaksi hanya dibuat sekali, dan struk menampilkan status pembayaran. | **Valid** |
| 21 | **Akses Checkout Guest** | Buka /checkout tanpa sesi pelanggan | HTTP 302 ke /login disertai pesan akses; keranjang tetap dapat dilihat tanpa login. | **Valid** |

### Pembaruan Pengujian Worksheet 6 (17 Desember 2026)

- Hasil ulang seluruh suite: **15 passed (224 assertions)** pada MySQL/MariaDB lokal.
- Ditambahkan skenario validasi password login salah, guest pada checkout/ulasan/pengaduan, perubahan stok sebelum checkout, QRIS idempoten, akun demo login melalui form resmi, dan pemisahan akses Admin/Owner.
- Status awal tiket baru distandardisasi menjadi open; tiket lama berstatus pending dimigrasikan ke open. Admin dapat memprosesnya menjadi diproses atau selesai, lalu pelanggan melihat balasan di portal member.
- Lampiran tambahan: [README.txt](../README.txt), [dump database](../database/ecrm_bakpia_bulek.sql), dan [bahan isian Worksheet 6](deliverable_ws6.md).