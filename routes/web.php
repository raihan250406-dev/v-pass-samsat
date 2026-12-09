<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaxpayerController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\AdminController;
use App\Models\Voucher;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

// Halaman Awal (Animasi + Live Katalog Promo + Marquee Mitra + Modal Gabung Mitra)
Route::get('/', function () {
    $nowWib = now();

    $availableVouchers = Voucher::where('status', 'approved')
        ->whereColumn('claimed_count', '<', 'quota')
        ->with('merchant')
        ->latest()
        ->get()
        ->filter(function ($voucher) use ($nowWib) {
            $approvedDate = Carbon::parse($voucher->updated_at ?? $voucher->created_at)
                ->setTimezone('Asia/Jakarta');
            $claimDeadline = $approvedDate->copy()->addDays((int) $voucher->max_claim_days)->endOfDay();

            return $nowWib->lessThanOrEqualTo($claimDeadline);
        })
        ->values();

    // Ambil daftar mitra merchant aktif untuk marquee berjalan
    $merchants = User::where('role', 'merchant')
        ->where('is_active', true)
        ->latest()
        ->get();

    return view('welcome', compact('availableVouchers', 'merchants'));
})->name('home');

// Pengajuan Gabung Mitra UMKM dari Modal Navbar
Route::post('/mitra/gabung', function (Request $request) {
    $validated = $request->validate([
        'merchant_name' => 'required|string|max:120',
        'pic_name'      => 'required|string|max:100',
        'phone'         => 'required|string|max:25',
        'category'      => 'required|string|max:60',
        'logo'          => 'required|file|mimes:png|mimetypes:image/png|max:10240',
        'address'       => 'required|string|max:255',
        'promo_plan'    => 'required|string|max:255',
    ], [
        'logo.required'  => 'Foto logo usaha wajib diunggah.',
        'logo.mimes'     => 'Foto logo wajib berformat PNG (.png).',
        'logo.mimetypes' => 'File logo harus berupa gambar PNG yang valid.',
        'logo.max'       => 'Ukuran foto logo maksimal 10 MB.',
    ]);

    $logoPath = $request->file('logo')->store('partner-logos', 'public');

    // Buat email sistem unik otomatis agar langsung masuk antrean aktivasi Admin Samsat
    $slug = Str::slug($validated['merchant_name'], '');
    $generatedEmail = ($slug ?: 'mitra') . '.' . rand(100, 999) . '@mitra-vpass.local';

    User::create([
        'name'          => $validated['pic_name'],
        'email'         => $generatedEmail,
        'password'      => Hash::make('vpass12345'),
        'role'          => 'merchant',
        'merchant_name' => strtoupper($validated['merchant_name']),
        'category'      => $validated['category'],
        'logo'          => $logoPath,
        'is_active'     => false, // Menunggu verifikasi & aktivasi Admin Samsat
    ]);

    return redirect()->route('home')
        ->with('partner_success', 'Pengajuan kemitraan ' . strtoupper($validated['merchant_name']) . ' berhasil dikirim! Tim UPPD Samsat Kab. Pemalang akan segera menghubungi WhatsApp (' . $validated['phone'] . ') untuk verifikasi & aktivasi akun.');
})->name('partner.apply');

// Login Wajib Pajak
Route::get('/login/wajib-pajak', [AuthController::class, 'showTaxpayerLogin'])->name('login.taxpayer');
Route::post('/login/wajib-pajak', [AuthController::class, 'taxpayerLogin']);

// Login Merchant & Admin
Route::get('/login/portal', [AuthController::class, 'showUserLogin'])->name('login.user');
Route::post('/login/portal', [AuthController::class, 'userLogin']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard & Klaim Wajib Pajak
Route::middleware('auth:taxpayer')->group(function () {
    Route::get('/wajib-pajak/dashboard', [TaxpayerController::class, 'dashboard'])->name('taxpayer.dashboard');
    Route::post('/wajib-pajak/klaim/{id}', [TaxpayerController::class, 'claimVoucher'])->name('taxpayer.claim');
});

// Portal Merchant (Dilindungi auth & role:merchant)
Route::middleware(['auth', 'role:merchant'])->prefix('merchant')->group(function () {
    Route::get('/dashboard', [MerchantController::class, 'dashboard'])->name('merchant.dashboard');
    Route::post('/redeem', [MerchantController::class, 'redeemVoucher'])->name('merchant.redeem');
    Route::post('/vouchers', [MerchantController::class, 'storeVoucher'])->name('merchant.vouchers.store');
    Route::get('/export-excel', [MerchantController::class, 'exportExcel'])->name('merchant.export');
});

// Panel Admin Samsat (Dilindungi auth & role:admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Approval Voucher Merchant
    Route::post('/vouchers/{id}/approve', [AdminController::class, 'approveVoucher'])->name('admin.vouchers.approve');
    Route::post('/vouchers/{id}/reject', [AdminController::class, 'rejectVoucher'])->name('admin.vouchers.reject');
    Route::delete('/vouchers/{id}', [AdminController::class, 'deleteVoucher'])->name('admin.vouchers.delete');

    // Kelola Akun Merchant
    Route::post('/merchants', [AdminController::class, 'storeMerchant'])->name('admin.merchants.store');
    Route::post('/merchants/{id}/toggle', [AdminController::class, 'toggleMerchant'])->name('admin.merchants.toggle');
    Route::delete('/merchants/{id}', [AdminController::class, 'deleteMerchant'])->name('admin.merchants.delete');

    // Kelola Data Wajib Pajak
    Route::post('/taxpayers', [AdminController::class, 'storeTaxpayer'])->name('admin.taxpayers.store');
    Route::delete('/taxpayers/{id}', [AdminController::class, 'deleteTaxpayer'])->name('admin.taxpayers.delete');
});