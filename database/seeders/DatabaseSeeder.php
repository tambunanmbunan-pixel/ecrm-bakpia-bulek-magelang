<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\Lead;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PointTransaction;
use App\Models\Product;
use App\Models\PromoCampaign;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        // 1. Akun Internal (Owner & Admin/Kasir)
        $owner = User::create([
            'name' => 'Ibu Hartini (Owner / Bulek)',
            'email' => 'owner@bakpiabulek.id',
            'phone' => '081126508899',
            'password' => $password,
            'role' => 'owner',
            'segment' => 'retail_lokal',
            'level_member' => 'platinum',
            'points' => 0,
            'points_expired_at' => now()->addYear(),
            'address' => 'Jl. Joyoningrat No.rt 06, RW.09, Karanggawang, Jumoyo, Kec. Salam, Kabupaten Magelang, Jawa Tengah 56484',
        ]);

        $admin = User::create([
            'name' => 'Rina Kusuma (Admin & Kasir)',
            'email' => 'admin@bakpiabulek.id',
            'phone' => '081126508800',
            'password' => $password,
            'role' => 'admin',
            'segment' => 'retail_lokal',
            'level_member' => 'platinum',
            'points' => 0,
            'points_expired_at' => now()->addYear(),
            'address' => 'Dusun Karanggawang, Kabupaten Magelang, Jawa Tengah',
        ]);

        // 2. 5 Akun Pelanggan (3 Segmen & 3 Tier Member)
        $hendra = User::create([
            'name' => 'Hendra Wijaya',
            'email' => 'hendra@hajatan.id',
            'phone' => '081392110445',
            'password' => $password,
            'role' => 'pelanggan',
            'segment' => 'grosir_hajatan',
            'level_member' => 'platinum',
            'points' => 920,
            'points_expired_at' => now()->addMonths(6),
            'address' => 'Jl. Ahmad Yani No. 48, Kota Magelang',
        ]);

        $sari = User::create([
            'name' => 'Sari Wulandari',
            'email' => 'sari@pelanggan.id',
            'phone' => '081227450112',
            'password' => $password,
            'role' => 'pelanggan',
            'segment' => 'wisatawan',
            'level_member' => 'gold',
            'points' => 340,
            'points_expired_at' => now()->addMonths(6),
            'address' => 'Jl. Kaliurang KM 6, Sleman, Yogyakarta',
        ]);

        $ani = User::create([
            'name' => 'Ani Rahmawati',
            'email' => 'ani@magelang.id',
            'phone' => '085729884120',
            'password' => $password,
            'role' => 'pelanggan',
            'segment' => 'retail_lokal',
            'level_member' => 'silver',
            'points' => 135,
            'points_expired_at' => now()->addMonths(5),
            'address' => 'Perum Bumirejo Blok C-12, Mungkid, Magelang',
        ]);

        $dimas = User::create([
            'name' => 'Dimas Pratama',
            'email' => 'dimas@wisata.id',
            'phone' => '082136778901',
            'password' => $password,
            'role' => 'pelanggan',
            'segment' => 'wisatawan',
            'level_member' => 'silver',
            'points' => 85,
            'points_expired_at' => now()->addMonths(6),
            'address' => 'Jl. Pandanaran No. 102, Semarang Tengah',
        ]);

        $ratna = User::create([
            'name' => 'Ratna Dewi Kusuma',
            'email' => 'ratna@hajatan.id',
            'phone' => '081229004411',
            'password' => $password,
            'role' => 'pelanggan',
            'segment' => 'grosir_hajatan',
            'level_member' => 'gold',
            'points' => 450,
            'points_expired_at' => now()->addMonths(6),
            'address' => 'Jl. Slamet Riyadi No. 215, Laweyan, Solo',
        ]);

        // 3. Produk Utama Bakpia Tradisional Bulek
        $kacangHijau = Product::create([
            'name' => 'Bakpia Rasa Kacang Hijau',
            'slug' => 'bakpia-rasa-kacang-hijau',
            'variant' => 'kacang_hijau',
            'description' => 'Resep klasik Bulek sejak 2018. Kulit bakpia panggang tipis berlapis dengan isian kacang hijau kupas lembut, manis pas, dan aroma mentega tradisional.',
            'composition' => 'Kacang hijau kupas pilihan, tepung terigu protein sedang, gula pasir murni, margarin, minyak nabati, sejumput garam.',
            'pieces_per_box' => 20,
            'shelf_life' => '4 hari suhu ruang · 7 hari kulkas',
            'price' => 38000,
            'stock_daily' => 46,
            'image' => 'images/products/bakpia_kacang_hijau_1797351194069.jpg',
            'is_featured' => true,
            'status' => 'active',
        ]);

        $ubiUngu = Product::create([
            'name' => 'Bakpia Rasa Ubi Ungu',
            'slug' => 'bakpia-rasa-ubi-ungu',
            'variant' => 'ubi_ungu',
            'description' => 'Varian favorit wisatawan berbahan ubi ungu asli petani lereng Magelang. Warna ungu alami tanpa pemanis buatan, tekstur pulen lembut dan legit.',
            'composition' => 'Ubi ungu segar lokal Magelang, tepung terigu, gula pasir, susu bubuk, margarin, minyak nabati.',
            'pieces_per_box' => 20,
            'shelf_life' => '4 hari suhu ruang · 7 hari kulkas',
            'price' => 42000,
            'stock_daily' => 32,
            'image' => 'images/products/bakpia_ubi_ungu_1797351197139.jpg',
            'is_featured' => true,
            'status' => 'active',
        ]);

        $paketHajatan = Product::create([
            'name' => 'Paket Kombinasi Hajatan',
            'slug' => 'paket-kombinasi-hajatan',
            'variant' => 'bundling',
            'description' => 'Paket khusus pernikahan, arisan, khitanan, dan acara instansi (10 boks Kacang Hijau + 10 boks Ubi Ungu, total 400 pcs). Gratis stiker ucapan nama acara.',
            'composition' => '10 Boks Bakpia Kacang Hijau + 10 Boks Bakpia Ubi Ungu + Gratis stiker ucapan & prioritas dapur panggang pagi.',
            'pieces_per_box' => 400,
            'shelf_life' => '4 hari suhu ruang (dipanggang hari H)',
            'price' => 720000,
            'stock_daily' => 10,
            'image' => 'images/products/bakpia_paket_hajatan_1797351196500.jpg',
            'is_featured' => true,
            'status' => 'active',
        ]);

        $paketDuo = Product::create([
            'name' => 'Paket Oleh-Oleh Duo Magelang',
            'slug' => 'paket-oleh-oleh-duo-magelang',
            'variant' => 'bundling',
            'description' => 'Bundling praktis berisi 2 boks Bakpia Kacang Hijau + 2 boks Bakpia Ubi Ungu (total 80 pcs) dalam tas jinjing kraft eksklusif siap bawa pulang.',
            'composition' => '2 Boks Bakpia Kacang Hijau (40 pcs) + 2 Boks Bakpia Ubi Ungu (40 pcs) + Tas Jinjing Kraft Bulek.',
            'pieces_per_box' => 80,
            'shelf_life' => '4 hari suhu ruang · 7 hari kulkas',
            'price' => 152000,
            'stock_daily' => 16,
            'image' => 'images/products/hero_bakpia_magelang_1797351194363.jpg',
            'is_featured' => false,
            'status' => 'active',
        ]);

        // 4. 20 Data Leads (Magelang, Yogyakarta, Semarang, Solo)
        $leadsData = [
            ['Rudi', 'Hartono', 'Panitia Pengajian Muntilan', 'rudi.hartono@gmail.com', '081215440988', 'Magelang', 'Tanya paket 35 boks untuk pengajian minggu depan di Muntilan.', 'new', null],
            ['Nadia', 'Permatasari', 'Borobudur Heritage Tour', 'nadia.tour@gmail.com', '085643218765', 'Magelang', 'Rombongan wisata Candi Borobudur cari 12 boks campur.', 'contacted', null],
            ['Bambang', 'Suryanto', 'Dinas Pertanian Kab. Magelang', 'bambang.s@instansi.id', '081328991102', 'Magelang', 'Panitia rapat dinas Kab. Magelang, butuh penawaran rutin snack rapat.', 'new', null],
            ['Siti', 'Aminah', 'Keluarga Besar Ibu Aminah', 'siti.aminah@yahoo.com', '081567890123', 'Magelang', 'Rencana pre-order 25 boks Kacang Hijau untuk acara khitanan.', 'contacted', null],
            ['Agus', 'Setiawan', 'Hotel Manohara Partner', 'agus.setiawan@gmail.com', '081226778899', 'Magelang', 'Tertarik konsinyasi atau pemesanan oleh-oleh tamu VIP mingguan.', 'new', null],
            ['Dewi', 'Lestari', 'Komunitas Sepeda Jogja', 'dewi.lestari@gmail.com', '081328112233', 'Yogyakarta', 'Gowes ke Borobudur akhir pekan, mau pesan 8 boks Ubi Ungu.', 'contacted', null],
            ['Fajar', 'Nugroho', 'Jogja Overland Travel', 'fajar.wisata@gmail.com', '085611229900', 'Yogyakarta', 'Mampir minggu pagi dari Yogyakarta bersama 15 peserta tur.', 'new', null],
            ['Tania', 'Putri', 'Event Organizer Sekar', 'tania.eo@gmail.com', '082134556677', 'Yogyakarta', 'Butuh 50 boks paket kombinasi untuk seminar kampus UGM.', 'contacted', null],
            ['Hendra', 'Wijaya', 'WO Wijaya Magelang', 'hendra@hajatan.id', '081392110445', 'Magelang', 'Sudah dikonversi menjadi Member Platinum segmen Grosir Hajatan.', 'converted', $hendra->id],
            ['Sari', 'Wulandari', null, 'sari@pelanggan.id', '081227450112', 'Yogyakarta', 'Wisatawan rutin mampir kawasan Mendut, dikonversi jadi Member Gold.', 'converted', $sari->id],
            ['Bagus', 'Prakoso', 'PT Sinar Mulia Semarang', 'bagus.prakoso@sinarmulia.co.id', '081225667788', 'Semarang', 'Bingkisan akhir tahun karyawan 40 boks kombinasi.', 'new', null],
            ['Maya', 'Kusuma', 'Semarang Foodies', 'maya.kusuma@gmail.com', '085740112233', 'Semarang', 'Minat paket oleh-oleh duo untuk titip jual di Semarang.', 'contacted', null],
            ['Eko', 'Wahyu', 'Koperasi Karyawan Undip', 'eko.wahyu@undip.id', '081390887766', 'Semarang', 'Tanya harga grosir pengiriman travel Semarang–Magelang.', 'new', null],
            ['Lina', 'Marlina', null, 'lina.marlina@gmail.com', '082244556611', 'Semarang', 'Mencari bakpia tanpa pengawet untuk oleh-oleh keluarga.', 'contacted', null],
            ['Dimas', 'Pratama', 'Kantor Akuntan Publik Semarang', 'dimas@wisata.id', '082136778901', 'Semarang', 'Dikonversi menjadi akun pelanggan setelah kunjungan toko.', 'converted', $dimas->id],
            ['Ratna', 'Dewi', 'Catering Sekar Solo', 'ratna@hajatan.id', '081229004411', 'Solo', 'Pelanggan katering acara pernikahan area Solo–Magelang.', 'converted', $ratna->id],
            ['Andi', 'Wibowo', 'Solo Batik Tour', 'andi.wibowo@solotour.id', '081329445566', 'Solo', 'Rombongan bus pariwisata 45 orang rencana singgah pukul 14.00.', 'new', null],
            ['Yuli', 'Astuti', 'Paguyuban Arisan Laweyan', 'yuli.astuti@gmail.com', '085628334455', 'Solo', 'Tanya pengiriman 20 boks bakpia hangat ke Solo.', 'contacted', null],
            ['Rizky', 'Fauzan', null, 'rizky.fauzan@gmail.com', '081904556677', 'Solo', 'Tertarik promo bundling Kacang Hijau & Ubi Ungu.', 'new', null],
            ['Endang', 'Sulastri', 'Majelis Taklim Mertoyudan', 'endang.mgl@gmail.com', '081399887766', 'Magelang', 'Rencana 40 boks acara syukuran bulan depan.', 'contacted', null],
        ];

        foreach ($leadsData as [$first, $last, $company, $email, $phone, $city, $notes, $status, $convertedId]) {
            Lead::create([
                'first_name' => $first,
                'last_name' => $last,
                'company' => $company,
                'email' => $email,
                'phone' => $phone,
                'city' => $city,
                'interest_notes' => $notes,
                'status' => $status,
                'converted_user_id' => $convertedId,
            ]);
        }

        // 5. Promo & Kampanye (Termasuk Cross-Selling & Voucher Member)
        PromoCampaign::create([
            'title' => 'Bundling Cross-Selling Hemat Rp3.000',
            'code' => 'CROSSUBI3K',
            'type' => 'bundling',
            'target_segment' => 'all',
            'discount_type' => 'nominal',
            'discount_value' => 3000,
            'min_boxes' => 4,
            'valid_from' => now()->subDays(15)->toDateString(),
            'valid_until' => now()->addMonths(3)->toDateString(),
            'status' => 'active',
            'delivered_count' => 145,
            'opened_count' => 112,
            'clicked_count' => 68,
        ]);

        PromoCampaign::create([
            'title' => 'Diskon 10% Member Setia Gold & Platinum',
            'code' => 'BULEK10',
            'type' => 'voucher',
            'target_segment' => 'wisatawan',
            'discount_type' => 'percent',
            'discount_value' => 10,
            'min_boxes' => 3,
            'valid_from' => now()->subDays(20)->toDateString(),
            'valid_until' => now()->addMonths(2)->toDateString(),
            'status' => 'active',
            'delivered_count' => 98,
            'opened_count' => 76,
            'clicked_count' => 41,
        ]);

        PromoCampaign::create([
            'title' => 'Potongan Rp50.000 Pesanan Hajatan',
            'code' => 'HAJATAN50K',
            'type' => 'campaign',
            'target_segment' => 'grosir_hajatan',
            'discount_type' => 'nominal',
            'discount_value' => 50000,
            'min_boxes' => 15,
            'valid_from' => now()->subDays(10)->toDateString(),
            'valid_until' => now()->addMonths(3)->toDateString(),
            'status' => 'active',
            'delivered_count' => 64,
            'opened_count' => 53,
            'clicked_count' => 29,
        ]);

        // 6. Sample Transaksi (Online Pre-Order & POS Kasir)
        $order1 = Order::create([
            'order_code' => 'BBM-20261202-0101',
            'user_id' => $hendra->id,
            'customer_name' => $hendra->name,
            'customer_phone' => $hendra->phone,
            'order_type' => 'online_preorder',
            'order_date' => now()->subDays(13),
            'pickup_date' => now()->subDays(12)->toDateString(),
            'payment_method' => 'Transfer Bank',
            'subtotal' => 792000,
            'discount_amount' => 79200,
            'total_amount' => 712800,
            'points_earned' => 710,
            'promo_code' => null,
            'status' => 'selesai',
            'notes' => 'Untuk hantaran lamaran, mohon stiker ucapan acara.',
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $kacangHijau->id,
            'quantity' => 12,
            'unit_price' => 38000,
            'subtotal' => 456000,
        ]);
        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $ubiUngu->id,
            'quantity' => 8,
            'unit_price' => 42000,
            'subtotal' => 336000,
        ]);

        $order2 = Order::create([
            'order_code' => 'BBM-20261206-0102',
            'user_id' => $sari->id,
            'customer_name' => $sari->name,
            'customer_phone' => $sari->phone,
            'order_type' => 'online_preorder',
            'order_date' => now()->subDays(9),
            'pickup_date' => now()->subDays(9)->toDateString(),
            'payment_method' => 'QRIS',
            'subtotal' => 156000,
            'discount_amount' => 3000,
            'total_amount' => 153000,
            'points_earned' => 150,
            'promo_code' => 'CROSSUBI3K',
            'status' => 'selesai',
            'notes' => 'Diambil pukul 15.00 sepulang dari Borobudur.',
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => $kacangHijau->id,
            'quantity' => 3,
            'unit_price' => 38000,
            'subtotal' => 114000,
        ]);
        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => $ubiUngu->id,
            'quantity' => 1,
            'unit_price' => 42000,
            'subtotal' => 42000,
        ]);

        $order3 = Order::create([
            'order_code' => 'BBM-20261209-0103',
            'user_id' => $ani->id,
            'customer_name' => $ani->name,
            'customer_phone' => $ani->phone,
            'order_type' => 'pos_kasir',
            'order_date' => now()->subDays(6),
            'pickup_date' => now()->subDays(6)->toDateString(),
            'payment_method' => 'Bayar di Toko',
            'subtotal' => 76000,
            'discount_amount' => 0,
            'total_amount' => 76000,
            'points_earned' => 70,
            'promo_code' => null,
            'status' => 'selesai',
            'notes' => 'Pembelian langsung di etalase Karanggawang.',
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $kacangHijau->id,
            'quantity' => 2,
            'unit_price' => 38000,
            'subtotal' => 76000,
        ]);

        $order4 = Order::create([
            'order_code' => 'BBM-20261214-0104',
            'user_id' => $ratna->id,
            'customer_name' => $ratna->name,
            'customer_phone' => $ratna->phone,
            'order_type' => 'online_preorder',
            'order_date' => now()->subDay(),
            'pickup_date' => now()->addDays(2)->toDateString(),
            'payment_method' => 'Transfer Bank',
            'subtotal' => 720000,
            'discount_amount' => 50000,
            'total_amount' => 670000,
            'points_earned' => 670,
            'promo_code' => 'HAJATAN50K',
            'status' => 'diproses',
            'notes' => 'Pre-order katering pernikahan, jadwal panggang kloter pagi.',
        ]);

        OrderItem::create([
            'order_id' => $order4->id,
            'product_id' => $paketHajatan->id,
            'quantity' => 1,
            'unit_price' => 720000,
            'subtotal' => 720000,
        ]);

        $order5 = Order::create([
            'order_code' => 'BBM-20261215-0105',
            'user_id' => $dimas->id,
            'customer_name' => $dimas->name,
            'customer_phone' => $dimas->phone,
            'order_type' => 'online_preorder',
            'order_date' => now(),
            'pickup_date' => now()->addDay()->toDateString(),
            'payment_method' => 'QRIS',
            'subtotal' => 118000,
            'discount_amount' => 0,
            'total_amount' => 118000,
            'points_earned' => 110,
            'promo_code' => null,
            'status' => 'pending',
            'notes' => 'Ambil sore sebelum pulang ke Semarang.',
        ]);

        OrderItem::create([
            'order_id' => $order5->id,
            'product_id' => $kacangHijau->id,
            'quantity' => 2,
            'unit_price' => 38000,
            'subtotal' => 76000,
        ]);
        OrderItem::create([
            'order_id' => $order5->id,
            'product_id' => $ubiUngu->id,
            'quantity' => 1,
            'unit_price' => 42000,
            'subtotal' => 42000,
        ]);

        // 7. Riwayat Poin Loyalitas
        PointTransaction::create([
            'user_id' => $sari->id,
            'order_id' => null,
            'type' => 'earn_register',
            'points' => 20,
            'description' => 'Bonus registrasi member baru Bakpia Bulek',
            'expires_at' => now()->addMonths(6),
        ]);
        PointTransaction::create([
            'user_id' => $sari->id,
            'order_id' => $order2->id,
            'type' => 'earn_order',
            'points' => 150,
            'description' => 'Poin transaksi BBM-20261206-0102 (Rp153.000)',
            'expires_at' => now()->addMonths(6),
        ]);
        PointTransaction::create([
            'user_id' => $sari->id,
            'order_id' => $order2->id,
            'type' => 'earn_review',
            'points' => 5,
            'description' => 'Bonus ulasan & rating pesanan BBM-20261206-0102',
            'expires_at' => now()->addMonths(6),
        ]);
        PointTransaction::create([
            'user_id' => $sari->id,
            'order_id' => null,
            'type' => 'redeem',
            'points' => -100,
            'description' => 'Penukaran Voucher Diskon Rp5.000',
            'voucher_code' => 'VCR-5K-SARI01',
            'expires_at' => now()->addMonths(3),
        ]);
        PointTransaction::create([
            'user_id' => $hendra->id,
            'order_id' => $order1->id,
            'type' => 'earn_order',
            'points' => 710,
            'description' => 'Poin transaksi BBM-20261202-0101 (Rp712.800)',
            'expires_at' => now()->addMonths(6),
        ]);

        // 8. Testimoni Pelanggan
        Testimonial::create([
            'user_id' => $hendra->id,
            'order_id' => $order1->id,
            'rating' => 5,
            'comment' => 'Pesan 20 boks untuk acara lamaran, pagi hari sudah hangat keluar dari oven dan semua tamu memuji isian kacang hijaunya yang lembut dan tidak bikin enek.',
            'is_approved' => true,
        ]);
        Testimonial::create([
            'user_id' => $sari->id,
            'order_id' => $order2->id,
            'rating' => 5,
            'comment' => 'Awalnya cuma mau beli Kacang Hijau, lalu coba penawaran tambah Ubi Ungu diskon Rp3.000. Ternyata ubi ungunya pulen banget, anak-anak suka!',
            'is_approved' => true,
        ]);
        Testimonial::create([
            'user_id' => $ani->id,
            'order_id' => $order3->id,
            'rating' => 5,
            'comment' => 'Sudah langganan sejak 2020. Sekarang lebih enak karena stok harian bisa dicek langsung di web sebelum mampir ke Dusun Karanggawang.',
            'is_approved' => true,
        ]);

        // 9. Keluhan & Tiket Layanan Pelanggan
        Complaint::create([
            'ticket_code' => 'TKT-20261208-001',
            'user_id' => $sari->id,
            'category' => 'Stok & Pre-Order',
            'title' => 'Info jadwal panggang kloter sore untuk Ubi Ungu',
            'message' => 'Kemarin sore ingin tambah 2 boks Ubi Ungu mendadak tapi stok di etalase sudah habis, mohon info jam panggang kloter sore.',
            'status' => 'selesai',
            'admin_response' => 'Terima kasih Bu Sari! Kloter panggang sore kami keluar pukul 15.30 WIB. Ibu dapat melakukan pre-order H-1 lewat website agar kuota boks langsung terkunci untuk Ibu.',
            'responded_by' => $admin->id,
            'responded_at' => now()->subDays(7),
        ]);
        Complaint::create([
            'ticket_code' => 'TKT-20261214-002',
            'user_id' => $dimas->id,
            'category' => 'Kualitas Produk',
            'title' => 'Sudut dus kemasan penyok saat diterima kurir',
            'message' => 'Salah satu sudut dus kemasan agak penyok saat diterima dari kurir lokal, untung isi bakpianya tetap utuh dan masih hangat.',
            'status' => 'pending',
        ]);
    }
}
