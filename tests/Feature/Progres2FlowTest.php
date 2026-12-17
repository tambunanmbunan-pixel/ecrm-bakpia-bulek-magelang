<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\Lead;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PointTransaction;
use App\Models\Product;
use App\Models\PromoCampaign;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Progres2FlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_checkout_and_member_actions_are_customer_only_and_reviews_are_public(): void
    {
        $this->get('/checkout')
            ->assertRedirect(route('login'))
            ->assertSessionHas('access_notice');

        $this->get('/member/testimoni')
            ->assertRedirect(route('login'))
            ->assertSessionHas('access_notice');
        $this->get('/member/pengaduan')
            ->assertRedirect(route('login'))
            ->assertSessionHas('access_notice');

        $this->post('/checkout', [])->assertRedirect(route('login'))->assertSessionHas('access_notice');
        $this->post('/member/testimoni', [])->assertRedirect(route('login'))->assertSessionHas('access_notice');
        $this->post('/member/pengaduan', [])->assertRedirect(route('login'))->assertSessionHas('access_notice');

        $this->get('/checkout');
        $this->post('/login', ['email' => 'sari@pelanggan.id', 'password' => 'password123'])
            ->assertRedirect(route('checkout'));

        $this->get('/ulasan')
            ->assertOk()
            ->assertSee('Ulasan Pembeli Terverifikasi');
    }

    public function test_invalid_password_stays_on_customer_login_with_error(): void
    {
        $this->from('/login')->post('/login', [
            'email' => 'sari@pelanggan.id',
            'password' => 'sandi-salah',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('email');
    }

    public function test_checkout_rejects_stock_that_changed_after_cart_addition(): void
    {
        $customer = User::where('email', 'ani@magelang.id')->firstOrFail();
        $product = Product::where('variant', 'kacang_hijau')->firstOrFail();
        $ordersBefore = Order::where('user_id', $customer->id)->count();
        $this->actingAs($customer);

        $this->post('/keranjang/tambah', ['product_id' => $product->id, 'quantity' => 2])
            ->assertSessionHas('success');
        $product->update(['stock_daily' => 1]);

        $this->from('/keranjang')->post('/checkout', [
            'customer_name' => $customer->name,
            'customer_phone' => $customer->phone,
            'pickup_date' => now()->addDay()->toDateString(),
            'payment_method' => 'QRIS',
        ])->assertRedirect('/keranjang')
            ->assertSessionHas('error', 'Stok Bakpia Rasa Kacang Hijau tidak mencukupi (tersisa 1 boks).');

        $this->assertSame($ordersBefore, Order::where('user_id', $customer->id)->count());
        $this->assertSame(1, $product->fresh()->stock_daily);
    }

    public function test_staff_demo_accounts_can_login_using_the_documented_login_forms(): void
    {
        $this->post('/login', ['email' => 'sari@pelanggan.id', 'password' => 'password123'])
            ->assertRedirect(route('member.dashboard'));
        $this->post('/logout');

        $this->post('/staff/login', ['email' => 'admin@bakpiabulek.id', 'password' => 'password123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/staff/logout');

        $this->post('/staff/login', ['email' => 'owner@bakpiabulek.id', 'password' => 'password123'])
            ->assertRedirect(route('owner.dashboard'));
    }

    public function test_member_retaining_redeem_points_testimonial_and_complaint(): void
    {
        $sari = User::where('email', 'sari@pelanggan.id')->firstOrFail();
        $sari->update(['points' => 240]);
        $initialPoints = 240;

        $this->actingAs($sari);

        // 1. Tukar 100 poin -> Voucher Rp5.000
        $this->post('/member/tukar-poin', ['reward_type' => 'voucher_5k'])
            ->assertRedirect(route('member.dashboard', ['tab' => 'poin']))
            ->assertSessionHas('success');

        $sari->refresh();
        $this->assertSame($initialPoints - 100, $sari->points);
        $voucher = PointTransaction::where('user_id', $sari->id)
            ->where('type', 'redeem')
            ->latest('id')
            ->first();
        $this->assertNotNull($voucher);
        $this->assertStringStartsWith('VCR-5K-', (string) $voucher->voucher_code);

        // 2. Tukar 250 poin saat saldo 240 -> ditolak
        $this->post('/member/tukar-poin', ['reward_type' => 'free_box'])
            ->assertSessionHas('error');

        // 3. Testimoni pada pesanan selesai (+5 poin, maks 1x per pesanan)
        $order = Order::create([
            'order_code' => 'BBM-TEST-REVIEW-01',
            'user_id' => $sari->id,
            'customer_name' => $sari->name,
            'customer_phone' => $sari->phone,
            'order_type' => 'online_preorder',
            'order_date' => now(),
            'payment_method' => 'QRIS',
            'subtotal' => 76000,
            'discount_amount' => 0,
            'total_amount' => 76000,
            'points_earned' => 70,
            'status' => 'selesai',
        ]);

        $pointsBeforeReview = $sari->points;
        $this->get('/member/testimoni')->assertOk()->assertSee('Tulis Ulasan')->assertSee('Rating Bintang');
        $this->post('/member/testimoni', [
            'order_id' => $order->id,
            'rating' => 5,
            'comment' => 'Bakpia hangat dan lembut, cocok untuk oleh-oleh keluarga!',
        ])->assertRedirect(route('member.dashboard', ['tab' => 'testimoni']))
            ->assertSessionHas('success');

        $sari->refresh();
        $this->assertSame($pointsBeforeReview + 5, $sari->points);
        $this->assertDatabaseHas('testimonials', ['order_id' => $order->id, 'rating' => 5]);
        $this->get('/member/testimoni')->assertSee('Bakpia hangat dan lembut, cocok untuk oleh-oleh keluarga!');

        // Duplikat ulasan pada pesanan sama ditolak
        $this->post('/member/testimoni', [
            'order_id' => $order->id,
            'rating' => 4,
            'comment' => 'Ulasan kedua seharusnya ditolak.',
        ])->assertSessionHas('error');

        // 4. Kirim Pengaduan / Tiket Keluhan
        $this->post('/member/pengaduan', [
            'category' => 'Pelayanan Toko',
            'title' => 'Konfirmasi jam ambil pre-order',
            'message' => 'Mohon informasi apakah pesanan bisa diambil pukul 07.45 WIB besok pagi.',
        ])->assertRedirect(route('member.dashboard', ['tab' => 'pengaduan']))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('complaints', [
            'user_id' => $sari->id,
            'title' => 'Konfirmasi jam ambil pre-order',
            'status' => 'open',
        ]);
        $newComplaint = Complaint::where('title', 'Konfirmasi jam ambil pre-order')->firstOrFail();
        $admin = User::where('email', 'admin@bakpiabulek.id')->firstOrFail();
        $this->actingAs($admin)->get('/admin/keluhan')->assertOk()->assertSee($newComplaint->ticket_code);
    }

    public function test_admin_pos_orders_products_leads_csv_complaints_and_campaigns(): void
    {
        $admin = User::where('email', 'admin@bakpiabulek.id')->firstOrFail();
        $ani = User::where('email', 'ani@magelang.id')->firstOrFail();
        $kh = Product::where('variant', 'kacang_hijau')->firstOrFail();
        $uu = Product::where('variant', 'ubi_ungu')->firstOrFail();

        $khStockBefore = $kh->stock_daily;
        $uuStockBefore = $uu->stock_daily;
        $aniPointsBefore = $ani->points;

        $this->actingAs($admin);

        // 1. POS validasi pembayaran tunai kurang -> ditolak
        $itemsJson = json_encode([
            ['product_id' => $kh->id, 'quantity' => 3],
            ['product_id' => $uu->id, 'quantity' => 1],
        ]);
        $this->post('/admin/pos', [
            'items_json' => $itemsJson,
            'user_id' => $ani->id,
            'payment_method' => 'Bayar di Toko',
            'paid_amount' => 50000,
            'cross_sell_applied' => 1,
        ])->assertSessionHas('error');

        // 2. POS berhasil (3*38000 + 42000 - 3000 = 153000 -> +150 poin)
        $this->post('/admin/pos', [
            'items_json' => $itemsJson,
            'user_id' => $ani->id,
            'payment_method' => 'Bayar di Toko',
            'paid_amount' => 200000,
            'cross_sell_applied' => 1,
        ])->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('pos_receipt_code');

        $kh->refresh();
        $uu->refresh();
        $ani->refresh();
        $this->assertSame($khStockBefore - 3, $kh->stock_daily);
        $this->assertSame($uuStockBefore - 1, $uu->stock_daily);
        $this->assertSame($aniPointsBefore + 150, $ani->points);

        // 3. Update status pesanan Pre-Order
        $pendingOrder = Order::where('status', 'pending')->firstOrFail();
        $this->patch("/admin/pesanan/{$pendingOrder->id}/status", ['status' => 'diproses'])
            ->assertSessionHas('success');
        $this->assertSame('diproses', $pendingOrder->fresh()->status);

        // 4. Quick update stok produk
        $this->patch("/admin/produk/{$kh->id}/stok", ['stock_daily' => 55])
            ->assertSessionHas('success');
        $this->assertSame(55, $kh->fresh()->stock_daily);

        // 5. Impor CSV Leads & Konversi Lead jadi Pelanggan
        $csv = "First Name,Last Name,Company,Email,Mobile,City\nWawan,Setiawan,Arisan Mungkid,wawan.csv@example.com,081355667788,Magelang";
        $this->post('/admin/leads/impor-csv', ['csv_text' => $csv])
            ->assertSessionHas('success');

        $lead = Lead::where('email', 'wawan.csv@example.com')->first();
        $this->assertNotNull($lead);

        $this->post("/admin/leads/{$lead->id}/konversi")->assertSessionHas('success');
        $lead->refresh();
        $this->assertSame('converted', $lead->status);
        $this->assertNotNull($lead->converted_user_id);
        $this->assertDatabaseHas('users', ['email' => 'wawan.csv@example.com', 'points' => 20]);

        // 6. Balas tiket keluhan -> otomatis status selesai
        $complaint = Complaint::where('status', 'open')->firstOrFail();
        $this->post("/admin/keluhan/{$complaint->id}/balas", [
            'admin_response' => 'Mohon maaf atas ketidaknyamanannya, kami ganti dengan kemasan baru.',
            'status' => 'selesai',
        ])->assertSessionHas('success');
        $this->assertSame('selesai', $complaint->fresh()->status);
        $customerWithTicket = User::findOrFail($complaint->user_id);
        $this->actingAs($customerWithTicket)
            ->get('/member/pengaduan')
            ->assertOk()
            ->assertSee('Mohon maaf atas ketidaknyamanannya, kami ganti dengan kemasan baru.');
        $this->actingAs($admin);

        // 7. Buat kampanye promo & simulasi kirim
        $this->post('/admin/promo', [
            'title' => 'Promo Tes Akhir Pekan',
            'code' => 'WEEKEND20',
            'type' => 'campaign',
            'target_segment' => 'wisatawan',
            'discount_type' => 'percent',
            'discount_value' => 15,
            'min_boxes' => 2,
            'valid_until' => now()->addMonth()->toDateString(),
        ])->assertSessionHas('success');

        $promo = PromoCampaign::where('code', 'WEEKEND20')->firstOrFail();
        $this->post("/admin/promo/{$promo->id}/simulasi")->assertSessionHas('success');
        $this->assertGreaterThan(0, $promo->fresh()->delivered_count);
    }

    public function test_owner_dashboard_exports_and_strict_rbac(): void
    {
        $owner = User::where('email', 'owner@bakpiabulek.id')->firstOrFail();
        $admin = User::where('email', 'admin@bakpiabulek.id')->firstOrFail();
        $pelanggan = User::where('email', 'sari@pelanggan.id')->firstOrFail();

        // Owner hanya dapat akses dashboard Owner, PDF, dan CSV.
        $this->actingAs($owner);
        $this->get('/owner/dashboard')->assertStatus(200)->assertSee('Executive Dashboard Owner')->assertSee('Operasional Toko');
        $this->get('/owner/laporan')->assertStatus(200)->assertSee('Laporan Bisnis e-CRM');
        $csvRes = $this->get('/owner/export/csv');
        $csvRes->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csvRes->headers->get('content-type'));
        $this->get('/admin/dashboard')->assertRedirect(route('owner.dashboard'));
        $this->get('/admin/pelanggan')->assertRedirect(route('owner.dashboard'));

        // Admin ditolak masuk halaman owner
        $this->actingAs($admin);
        $this->get('/owner/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->get('/owner/export/csv')->assertRedirect(route('admin.dashboard'));

        // Pelanggan ditolak masuk admin & owner
        $this->actingAs($pelanggan);
        $this->get('/admin/dashboard')->assertRedirect(route('member.dashboard'));
        $this->get('/owner/dashboard')->assertRedirect(route('member.dashboard'));
    }

    public function test_redeemed_point_voucher_deducts_checkout_and_pos_rejects_excess_stock(): void
    {
        // Guest ditolak akses portal member -> redirect ke /login; akses admin/owner -> redirect ke /staff/login
        $this->get('/member/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('staff.login'));
        $this->get('/owner/dashboard')->assertRedirect(route('staff.login'));

        $sari = User::where('email', 'sari@pelanggan.id')->firstOrFail();
        $kh = Product::where('variant', 'kacang_hijau')->firstOrFail();

        // Pelanggan pakai voucher hasil tukar poin (VCR-5K-SARI01 dari seeder) saat checkout
        $this->actingAs($sari);
        $this->post('/keranjang/tambah', ['product_id' => $kh->id, 'quantity' => 1]);
        $this->post('/keranjang/promo', ['promo_code' => 'VCR-5K-SARI01'])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('success');

        $this->post('/checkout', [
            'customer_name' => $sari->name,
            'customer_phone' => $sari->phone,
            'pickup_date' => now()->addDay()->toDateString(),
            'payment_method' => 'QRIS',
        ]);

        $order = Order::where('user_id', $sari->id)->latest('id')->first();
        $this->assertNotNull($order);
        // 1 boks Kacang Hijau (38000) - voucher 5000 = 33000
        $this->assertSame(38000, $order->subtotal);
        $this->assertSame(5000, $order->discount_amount);
        $this->assertSame(33000, $order->total_amount);

        // POS menolak jumlah boks melebihi stock_daily
        $admin = User::where('email', 'admin@bakpiabulek.id')->firstOrFail();
        $this->actingAs($admin);
        $kh->refresh();
        $this->post('/admin/pos', [
            'items_json' => json_encode([['product_id' => $kh->id, 'quantity' => $kh->stock_daily + 10]]),
            'payment_method' => 'QRIS',
        ])->assertSessionHas('error');
    }
}
