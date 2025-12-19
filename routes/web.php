<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Admin Livewire Components
use App\Livewire\Admin\Ras\ManageRas;
use App\Livewire\Admin\EstimasiHarga\ManageEstimasi;
use App\Livewire\Admin\Kambing\ManageKambing;
use App\Livewire\Admin\Penjualan\ManagePenjualan;
use App\Livewire\Admin\Pembayaran\TransferApproval;
use App\Livewire\Admin\Laporan\Index as LaporanIndex;
use App\Livewire\Admin\Users\Index as UsersIndex;
use App\Livewire\Admin\Settings\Index as SettingsIndex;
use App\Livewire\Admin\Dashboard as AdminDashboard;

// Kasir Livewire Components
use App\Livewire\Kasir\Dashboard as KasirDashboard;
use App\Livewire\Kasir\ManagePenjualan as KasirManagePenjualan;
use App\Livewire\Kasir\ViewKambing;
use App\Livewire\Kasir\ViewLaporan;
use App\Livewire\Kasir\ViewEstimasi;

// ----------------------------------------
// PUBLIC ROUTE
// ----------------------------------------
Route::get('/', fn () => redirect()->route('login'));

// Default dashboard redirect based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('kasir.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ----------------------------------------
// ADMIN ROUTES (Admin Only)
// ----------------------------------------
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    
    Route::get('/dashboard', AdminDashboard::class)
        ->name('admin.dashboard');

    Route::get('/manajemen-ras', ManageRas::class)
        ->name('admin.manajemen-ras');

    Route::get('/estimasi-harga', ManageEstimasi::class)
        ->name('admin.estimasi-harga');

    Route::get('/data-kambing', ManageKambing::class)
        ->name('admin.data-kambing');

    Route::get('/penjualan', ManagePenjualan::class)
        ->name('admin.penjualan');

    Route::get('/pembayaran', TransferApproval::class)
        ->name('admin.pembayaran');

    Route::get('/laporan', LaporanIndex::class)
        ->name('admin.laporan');

    Route::get('/users', UsersIndex::class)
        ->name('admin.users');

    Route::get('/settings', SettingsIndex::class)
        ->name('admin.settings');
});

// ----------------------------------------
// KASIR ROUTES (Kasir Only)
// ----------------------------------------
Route::prefix('kasir')->middleware(['auth', 'role:kasir'])->group(function () {
    
    Route::get('/dashboard', KasirDashboard::class)
        ->name('kasir.dashboard');

    Route::get('/penjualan', KasirManagePenjualan::class)
        ->name('kasir.penjualan');

    Route::get('/data-kambing', ViewKambing::class)
        ->name('kasir.data-kambing');

    Route::get('/laporan', ViewLaporan::class)
        ->name('kasir.laporan');

    Route::get('/estimasi-harga', ViewEstimasi::class)
        ->name('kasir.estimasi-harga');
});

// ----------------------------------------
// PROFILE ROUTES
// ----------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

