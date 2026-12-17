<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Order;
use App\Models\PointTransaction;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Progres1FlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_home_page_and_lead_capture_save_to_mysql(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200)
            ->assertSee('Bakpia Hangat Magelang')
            ->assertSee('Minta Info / Pesan Hajatan')
            ->assertSee('Dusun Karanggawang')
            ->assertDontSee('/admin/dashboard')
            ->assertDontSee('/owner/dashboard')
            ->assertDontSee('Mode Demo Peran');

        $leadResponse = $this->post('/leads', [
            'name' => 'Budi Santoso',
            'phone' => '081299887766',
            'email' => 'budi.santoso@example.com',
            'city' => 'Magelang',
            'segment' => 'grosir_hajatan',
            'interest_notes' => 'Butuh 30 boks untuk acara syukuran.',
        ]);

        $leadResponse->assertRedirect(url('/').'#form-penawaran');
        $this->assertDatabaseHas('leads', [
            'first_name' => 'Budi',
            'last_name' => 'Santoso',
            'phone' => '081299887766',
            'status' => 'new',
        ]);
    }

    public function test_catalog_filter_search_and_product_detail(): void
    {
        $this->get('/katalog')
            ->assertStatus(200)
            ->assertSee('Bakpia Rasa Kacang Hijau')
            ->assertSee('Bakpia Rasa Ubi Ungu')
            ->assertSee('maps.google.com/maps');

        $this->get('/katalog?varian=ubi_ungu')
            ->assertStatus(200)
            ->assertSee('Bakpia Rasa Ubi Ungu')
            ->assertDontSee('Bakpia Rasa Kacang Hijau');

        $this->get('/produk/bakpia-rasa-kacang-hijau')
            ->assertStatus(200)
            ->assertSee('Komposisi Bahan')
            ->assertSee('Stok Harian Tersedia');
    }

    public function test_registration_grants_20_points_and_prevents_duplicates(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Member Baru',
            'email' => 'member.baru@example.com',
            'phone' => '081234509876',
            'segment' => 'wisatawan',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('member.dashboard'));

        $user = User::where('email', 'member.baru@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('pelanggan', $user->role);
        $this->assertSame('silver', $user->level_member);
        $this->assertSame(20, $user->points);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $this->assertDatabaseHas('point_transactions', [
            'user_id' => $user->id,
            'type' => 'earn_register',
            'points' => 20,
        ]);

        // Logout and attempt duplicate email/phone registration
        $this->post('/logout');
        $dupResponse = $this->post('/register', [
            'name' => 'Duplikat',
            'email' => 'member.baru@example.com',
            'phone' => '081234509876',
            'segment' => 'retail_lokal',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $dupResponse->assertSessionHasErrors(['email', 'phone']);
    }

    public function test_multi_role_login_and_rbac_protection(): void
    {
        // Admin login melalui gerbang khusus /staff/login
        $this->get('/staff/login')->assertStatus(200)->assertSee('Portal Internal Staf');
        $this->post('/staff/demo-login', ['demo_email' => 'admin@bakpiabulek.id'])
            ->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/dashboard')->assertStatus(200)->assertSee('Dashboard Operasional');
        $this->get('/owner/dashboard')->assertRedirect(route('admin.dashboard'));

        $this->post('/staff/logout')->assertRedirect(route('staff.login'));

        // Owner login melalui gerbang khusus /staff/login dan hanya dapat membuka area Owner.
        $this->post('/staff/demo-login', ['demo_email' => 'owner@bakpiabulek.id'])
            ->assertRedirect(route('owner.dashboard'));
        $this->get('/owner/dashboard')->assertStatus(200)->assertSee('Executive Dashboard Owner')->assertSee('Operasional Toko');
        $this->get('/admin/dashboard')->assertRedirect(route('owner.dashboard'));

        $this->post('/staff/logout')->assertRedirect(route('staff.login'));

        // Pelanggan login melalui /login & ditolak di /staff/login
        $this->post('/staff/login', ['email' => 'sari@pelanggan.id', 'password' => 'password123'])
            ->assertSessionHasErrors('email');

        $this->post('/demo-login', ['demo_email' => 'sari@pelanggan.id'])
            ->assertRedirect(route('member.dashboard'));
        $this->get('/member/dashboard')->assertStatus(200)->assertSee('Sugeng Rawuh');
        $this->get('/member/poin')->assertStatus(200)->assertSee('Tukar Poin Loyalitas');
        $this->get('/member/testimoni')->assertStatus(200)->assertSee('Tulis Ulasan');
        $this->get('/member/pengaduan')->assertStatus(200)->assertSee('Kirim Pengaduan');
        $this->get('/admin/dashboard')->assertRedirect(route('member.dashboard'));
        $this->get('/owner/dashboard')->assertRedirect(route('member.dashboard'));

        $this->post('/logout');

        // Staf ditolak masuk melalui form login pelanggan /login
        $this->post('/login', ['email' => 'admin@bakpiabulek.id', 'password' => 'password123'])
            ->assertSessionHasErrors('email');
    }

    public function test_full_cart_cross_sell_promo_checkout_stock_and_points_in_mysql(): void
    {
        $user = User::where('email', 'ani@magelang.id')->firstOrFail();
        $initialPoints = $user->points; // 135 (silver)

        $kacangHijau = Product::where('variant', 'kacang_hijau')->firstOrFail();
        $ubiUngu = Product::where('variant', 'ubi_ungu')->firstOrFail();
        $initialStockKH = $kacangHijau->stock_daily;
        $initialStockUU = $ubiUngu->stock_daily;

        $this->actingAs($user);

        // 1. Validasi stok: tolak jika melebihi stock_daily
        $this->post('/keranjang/tambah', [
            'product_id' => $kacangHijau->id,
            'quantity' => $initialStockKH + 5,
        ])->assertSessionHas('error');

        // 2. Tambah 3 boks Kacang Hijau -> memicu rekomendasi Cross-Selling
        $this->post('/keranjang/tambah', [
            'product_id' => $kacangHijau->id,
            'quantity' => 3,
        ])->assertSessionHas('success');

        $this->get('/keranjang')
            ->assertStatus(200)
            ->assertSee('Tambah 1 Boks Bakpia Ubi Ungu dengan potongan harga Rp3.000!');

        // 3. Klik 1-klik Cross-Selling -> tambah 1 boks Ubi Ungu (-Rp3.000)
        $this->post('/keranjang/cross-sell')->assertRedirect(route('cart.index'));

        // 4. Terapkan kode promo BULEK10 (diskon 10%, min 3 boks)
        $this->post('/keranjang/promo', ['promo_code' => 'BULEK10'])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('success');

        // 5. Checkout!
        // Subtotal = 3*38000 (114000) + 1*42000 (42000) = 156000
        // Cross-sell = 3000, BULEK10 (10%) = 15600 => Total discount = 18600
        // Total = 156000 - 18600 = 137400 => Earned points = floor(137400 / 10000) * 10 = 130
        $checkoutResponse = $this->post('/checkout', [
            'customer_name' => $user->name,
            'customer_phone' => $user->phone,
            'pickup_date' => now()->addDay()->toDateString(),
            'payment_method' => 'QRIS',
            'notes' => 'Ambil pukul 10.00 WIB',
        ]);

        $order = Order::where('user_id', $user->id)->latest('id')->first();
        $this->assertNotNull($order);
        $checkoutResponse->assertRedirect(route('orders.receipt', $order->order_code));

        // Verifikasi total, diskon, & poin pada tabel orders
        $this->assertSame(156000, $order->subtotal);
        $this->assertSame(18600, $order->discount_amount);
        $this->assertSame(137400, $order->total_amount);
        $this->assertSame(130, $order->points_earned);

        // Verifikasi pengurangan stok harian di MySQL
        $kacangHijau->refresh();
        $ubiUngu->refresh();
        $this->assertSame($initialStockKH - 3, $kacangHijau->stock_daily);
        $this->assertSame($initialStockUU - 1, $ubiUngu->stock_daily);

        // Poin QRIS baru dikreditkan setelah simulasi pembayaran terkonfirmasi.
        $user->refresh();
        $this->assertSame($initialPoints, $user->points);
        $this->assertSame('pending', $order->payment_status);
        $this->get(route('orders.receipt', $order->order_code))
            ->assertSee('NMID Simulasi: ID1026000881234')
            ->assertSee('Simulasi Scan & Konfirmasi Pembayaran QRIS');
        $this->post(route('orders.qris.confirm', $order->order_code))
            ->assertRedirect(route('orders.receipt', $order->order_code));
        $this->post(route('orders.qris.confirm', $order->order_code))
            ->assertRedirect(route('orders.receipt', $order->order_code));
        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertNotNull($order->paid_at);
        $user->refresh();
        $this->assertSame($initialPoints + 130, $user->points);
        $this->assertDatabaseHas('point_transactions', [
            'user_id' => $user->id,
            'order_id' => $order->id,
            'type' => 'earn_order',
            'points' => 130,
        ]);

        // Verifikasi halaman Struk Digital bisa dibuka
        $this->get(route('orders.receipt', $order->order_code))
            ->assertStatus(200)
            ->assertSee($order->order_code)
            ->assertSee('Cetak Struk');

        // Verifikasi edit profil di Portal Member
        $this->put('/member/profil', [
            'name' => 'Ani Rahmawati Updated',
            'phone' => $user->phone,
            'segment' => 'retail_lokal',
            'address' => 'Mungkid, Magelang',
        ])->assertRedirect(route('member.dashboard', ['tab' => 'profil']));

        $user->refresh();
        $this->assertSame('Ani Rahmawati Updated', $user->name);
    }
}
