<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Front\AboutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Front\LandingController;
use App\Http\Controllers\Front\ProductController;
use App\Http\Controllers\Pelanggan\CartController;
use App\Http\Controllers\Pelanggan\CheckoutController;
use App\Http\Controllers\Dashboard\AdminController;
use App\Http\Controllers\Dashboard\KasirController;
use App\Http\Controllers\Dashboard\PemilikController;
use App\Http\Controllers\Dashboard\ApotekerController;
use App\Http\Controllers\Dashboard\KaryawanController;
// Apoteker Controllers
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\Kasir\PosController;
// Kasir Controllers
use App\Http\Controllers\Dashboard\Admin\ObatController;
use App\Http\Controllers\Dashboard\Admin\LaporanController;
// Karyawan Controllers
use App\Http\Controllers\Dashboard\Admin\PelangganController;
use App\Http\Controllers\Dashboard\Kasir\TransaksiController;
use App\Http\Controllers\Dashboard\Apoteker\ObatController as ApotekerObatController;
use App\Http\Controllers\Dashboard\Apoteker\ResepController as ApotekerResepController;
use App\Http\Controllers\Dashboard\PengaturanController;
use App\Http\Controllers\Dashboard\Admin\TransaksiController as AdminTransaksiController;

// ==================== PUBLIC ROUTES ====================
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Logout route (available for both authenticated users and guests)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Products (public access)
Route::controller(ProductController::class)->group(function () {
    Route::get('/products', 'index')->name('products.index');
    Route::get('/products/{id}', 'show')->name('products.show');
});

// About Pages
Route::controller(AboutController::class)->group(function () {
    Route::get('/about/profil', 'profil')->name('about.profil');
    Route::get('/about/visi-misi', 'visiMisi')->name('about.visi-misi');
    Route::get('/about/sejarah', 'sejarah')->name('about.sejarah');
});

// ==================== PELANGGAN ROUTES ====================
Route::middleware(['auth:pelanggan'])->group(function () {
    Route::prefix('cart')->name('cart.')->controller(CartController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/add/{id}', 'add')->name('add');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    });

    Route::prefix('checkout')->name('checkout.')->controller(CheckoutController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
    });

    // Orders route (Success/History)
    Route::prefix('orders')->name('pelanggan.orders.')->controller(\App\Http\Controllers\Pelanggan\OrderController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{id}', 'show')->name('show');
        Route::put('/{id}/update-status', 'updateStatus')->name('update-status');
    });

    // Address Management (Update only, Index moved to Profil)
    Route::put('/alamat/update', [\App\Http\Controllers\Pelanggan\AlamatController::class, 'update'])->name('pelanggan.alamat.update');

    // Profile & Settings
    Route::prefix('profil')->name('pelanggan.profil.')->controller(\App\Http\Controllers\Pelanggan\ProfilController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::put('/update', 'update')->name('update');
    });
});

// ==================== AUTHENTICATED ROUTES ====================
Route::middleware(['auth'])->group(function () {
    // Dashboard redirect
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ==================== SHARED ROUTES ====================
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan/update', [PengaturanController::class, 'update'])->name('pengaturan.update');

    // ==================== ADMIN ROUTES ====================
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::resource('obat', ObatController::class)->only(['index', 'show']);
        Route::put('obat/{obat}/update-stok', [ObatController::class, 'updateStok'])->name('obat.update-stok');
        Route::resource('pelanggan', PelangganController::class);
        Route::prefix('transaksi')->name('transaksi.')->controller(AdminTransaksiController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{transaksi}', 'show')->name('show');
            Route::get('/{transaksi}/print', 'print')->name('print');
            Route::put('/{transaksi}/update-status', 'updateStatus')->name('update-status');
        });
        Route::controller(App\Http\Controllers\Dashboard\Admin\StokController::class)->prefix('stok')->name('stok.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{obat}/edit', 'edit')->name('edit');
            Route::put('/{obat}', 'update')->name('update');
        });
        
        Route::resource('pembelian', App\Http\Controllers\Dashboard\Admin\PembelianController::class)->names('pembelian');
    });

    // Route pemilik yang belum ada:
    Route::middleware(['role:pemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
        Route::get('/dashboard', [PemilikController::class, 'index'])->name('dashboard');
        Route::resource('user', \App\Http\Controllers\Dashboard\Pemilik\UserController::class);
        Route::resource('metode-bayar', \App\Http\Controllers\Dashboard\Pemilik\MetodeBayarController::class);
        Route::resource('jenis-pengiriman', \App\Http\Controllers\Dashboard\Pemilik\JenisPengirimanController::class);
        Route::resource('distributor', \App\Http\Controllers\Dashboard\Pemilik\DistributorController::class);
        Route::get('/laporan-keuangan', [PemilikController::class, 'laporanKeuangan'])->name('laporan-keuangan');
    });

    // ==================== APOTEKER ROUTES ====================
    Route::middleware(['role:apoteker'])->prefix('apoteker')->name('apoteker.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [ApotekerController::class, 'index'])->name('dashboard');

        // Obat Management
        Route::resource('jenis', \App\Http\Controllers\Dashboard\Apoteker\JenisObatController::class)->parameters(['jenis' => 'jenis']);
        Route::prefix('obat')->name('obat.')->controller(ApotekerObatController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{obat}', 'show')->name('show');
            Route::get('/{obat}/edit', 'edit')->name('edit');
            Route::put('/{obat}', 'update')->name('update');
            Route::delete('/{obat}', 'destroy')->name('destroy');
            Route::put('/{obat}/update-stok', 'updateStok')->name('update-stok');
        });

        // Resep Management
        Route::prefix('resep')->name('resep.')->controller(ApotekerResepController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{resep}', 'show')->name('show');
            Route::post('/{resep}/verify', 'verify')->name('verify');
            Route::put('/{resep}', 'update')->name('update');
        });

        // Pesanan Routes (Order Flow)
        Route::prefix('pesanan')->name('pesanan.')->controller(\App\Http\Controllers\Dashboard\Apoteker\PesananController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{pesanan}', 'show')->name('show');
            Route::put('/{pesanan}/update-status', 'updateStatus')->name('update-status');
        });

    });

    // ==================== KASIR ROUTES ====================
    Route::middleware(['role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [KasirController::class, 'index'])->name('dashboard');

        // POS System
        Route::prefix('pos')->name('pos.')->controller(PosController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/search', 'searchObat')->name('search');
            Route::post('/process', 'processPayment')->name('process');
            Route::get('/receipt/{id}', 'printReceipt')->name('print');
        });

        // Transaction Management
        Route::prefix('transaksi')->name('transaksi.')->controller(TransaksiController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{transaksi}', 'show')->name('show');
            Route::delete('/{transaksi}', 'destroy')->name('destroy');
            Route::put('/{transaksi}/complete', 'complete')->name('complete');
        });
    });

    // ==================== KARYAWAN ROUTES ====================
    Route::middleware(['role:karyawan'])->prefix('karyawan')->name('karyawan.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [KaryawanController::class, 'index'])->name('dashboard');


        // Pengiriman Management
        Route::prefix('pengiriman')->name('pengiriman.')->controller(\App\Http\Controllers\Dashboard\Karyawan\PengirimanController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{pengiriman}/edit', 'edit')->name('edit');
            Route::put('/{pengiriman}', 'update')->name('update');
        });

        // Transaction Management (New for Karyawan)
        Route::prefix('transaksi')->name('transaksi.')->controller(\App\Http\Controllers\Dashboard\Karyawan\TransaksiController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{transaksi}', 'show')->name('show');
            Route::put('/{transaksi}/update-status', 'updateStatus')->name('update-status');
        });
    });
});