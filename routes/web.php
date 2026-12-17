<?php

use App\Http\Controllers\Admin\ComplaintTestimonialController as AdminComplaintController;
use App\Http\Controllers\Admin\CustomerLeadController as AdminCustomerLeadController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PromoCampaignController as AdminPromoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\StaffAuthController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. AREA PUBLIK & STOREFRONT (Tanpa Login) — Strategi Acquiring & Enhancing
// =========================================================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/leads', [HomeController::class, 'storeLead'])->name('leads.store');

Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/produk/{slug}', [CatalogController::class, 'show'])->name('products.show');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::post('/keranjang/ubah', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/hapus/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/keranjang/cross-sell', [CartController::class, 'applyCrossSell'])->name('cart.cross-sell');
Route::post('/keranjang/upsell', [CartController::class, 'toggleUpsell'])->name('cart.upsell');
Route::post('/keranjang/promo', [CartController::class, 'applyPromo'])->name('cart.promo');
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/checkout', [CartController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout.store');
    Route::post('/pesanan/{orderCode}/qris-konfirmasi', [CartController::class, 'confirmQris'])->name('orders.qris.confirm');
});
Route::get('/pesanan/{orderCode}/struk', [CartController::class, 'receipt'])->name('orders.receipt');
Route::get('/ulasan', [HomeController::class, 'reviews'])->name('testimonials.public');

// =========================================================================
// 2. AUTENTIKASI PELANGGAN (/login & /register) — Khusus Role Pelanggan
// =========================================================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/demo-login', [AuthController::class, 'demoLogin'])->name('demo.login');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// =========================================================================
// 3. AREA MEMBER PELANGGAN (/member/...) — RBAC: role:pelanggan
// =========================================================================
Route::middleware(['auth', 'role:pelanggan'])->prefix('member')->name('member.')->group(function () {
    Route::get('/', fn () => redirect()->route('member.dashboard'));
    Route::get('/dashboard', [MemberController::class, 'dashboard'])->defaults('tab', 'riwayat')->name('dashboard');
    Route::get('/poin', [MemberController::class, 'dashboard'])->defaults('tab', 'poin')->name('points');
    Route::get('/testimoni', [MemberController::class, 'dashboard'])->defaults('tab', 'testimoni')->name('testimonials');
    Route::get('/pengaduan', [MemberController::class, 'dashboard'])->defaults('tab', 'pengaduan')->name('complaints');

    Route::put('/profil', [MemberController::class, 'updateProfile'])->name('profile.update');
    Route::post('/tukar-poin', [MemberController::class, 'redeemPoints'])->name('points.redeem');
    Route::post('/testimoni', [MemberController::class, 'storeTestimonial'])->name('testimonials.store');
    Route::post('/pengaduan', [MemberController::class, 'storeComplaint'])->name('complaints.store');
});

// =========================================================================
// 4. GERBANG LOGIN INTERNAL STAF & OWNER (/staff/login)
// =========================================================================
Route::prefix('staff')->name('staff.')->group(function () {
    Route::get('/login', [StaffAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [StaffAuthController::class, 'login'])->name('login.post');
    Route::post('/demo-login', [StaffAuthController::class, 'demoLogin'])->name('demo.login');
    Route::post('/logout', [StaffAuthController::class, 'logout'])->middleware('auth')->name('logout');
});

Route::get('/admin/login', fn () => redirect()->route('staff.login'));

// =========================================================================
// 5. PANEL INTERNAL ADMIN & KASIR POS (/admin/...) — RBAC: role:admin,owner
// =========================================================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/pos', [AdminDashboardController::class, 'storePos'])->name('pos.store');

    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/pesanan/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('/produk', [AdminProductController::class, 'index'])->name('products.index');
    Route::post('/produk', [AdminProductController::class, 'store'])->name('products.store');
    Route::put('/produk/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::patch('/produk/{product}/stok', [AdminProductController::class, 'updateStock'])->name('products.stock');
    Route::delete('/produk/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/pelanggan', [AdminCustomerLeadController::class, 'index'])->name('customers.index');
    Route::post('/pelanggan', [AdminCustomerLeadController::class, 'storeCustomer'])->name('customers.store');
    Route::put('/pelanggan/{customer}', [AdminCustomerLeadController::class, 'updateCustomer'])->name('customers.update');
    Route::post('/leads', [AdminCustomerLeadController::class, 'storeLead'])->name('leads.store');
    Route::post('/leads/{lead}/konversi', [AdminCustomerLeadController::class, 'convertLead'])->name('leads.convert');
    Route::post('/leads/impor-csv', [AdminCustomerLeadController::class, 'importLeadsCsv'])->name('leads.import');
    Route::delete('/leads/{lead}', [AdminCustomerLeadController::class, 'destroyLead'])->name('leads.destroy');

    Route::get('/keluhan', [AdminComplaintController::class, 'index'])->name('complaints.index');
    Route::post('/keluhan/{complaint}/balas', [AdminComplaintController::class, 'respond'])->name('complaints.respond');
    Route::patch('/testimoni/{testimonial}/toggle', [AdminComplaintController::class, 'toggleTestimonial'])->name('testimonials.toggle');
    Route::delete('/testimoni/{testimonial}', [AdminComplaintController::class, 'destroyTestimonial'])->name('testimonials.destroy');

    Route::get('/promo', [AdminPromoController::class, 'index'])->name('promos.index');
    Route::post('/promo', [AdminPromoController::class, 'store'])->name('promos.store');
    Route::patch('/promo/{promo}/toggle', [AdminPromoController::class, 'toggleStatus'])->name('promos.toggle');
    Route::post('/promo/{promo}/simulasi', [AdminPromoController::class, 'simulateSend'])->name('promos.simulate');
    Route::delete('/promo/{promo}', [AdminPromoController::class, 'destroy'])->name('promos.destroy');
});

// =========================================================================
// 6. PANEL INTERNAL EXECUTIVE OWNER (/owner/...) — RBAC: role:owner
// =========================================================================
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/', fn () => redirect()->route('owner.dashboard'));
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [OwnerDashboardController::class, 'exportPdf'])->name('export.pdf');
    Route::get('/export/csv', [OwnerDashboardController::class, 'exportCsv'])->name('export.csv');
});
