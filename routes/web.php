<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\UserController;
use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

// ==========================================
// LANDING PAGE & AUTENTIKASI
// ==========================================
Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ==========================================
// RUTE MAHASISWA
// ==========================================
Route::get('/mahasiswa/dashboard', function () {
    $userId = Auth::id();

    $jumlahMenunggu = Peminjaman::where('user_id', $userId)
        ->where('status', 'Pending')
        ->count();

    $jumlahDipinjam = Peminjaman::where('user_id', $userId)
        ->where('status', 'Disetujui')
        ->count();

    $totalRiwayat = Peminjaman::where('user_id', $userId)->count();

    $riwayats = Peminjaman::with('barang')
        ->where('user_id', $userId)
        ->latest()
        ->take(5)
        ->get();

    return view('mahasiswa.index', compact(
        'jumlahMenunggu',
        'jumlahDipinjam',
        'totalRiwayat',
        'riwayats'
    ));
})->name('mahasiswa.dashboard');

Route::get('/mahasiswa/barang', function () {
    $barangs = Barang::latest()->get();

    return view('mahasiswa.barang.index', compact('barangs'));
});

Route::get('/mahasiswa/peminjaman', [PeminjamanController::class, 'index'])
    ->name('mahasiswa.peminjaman.index');

Route::post('/mahasiswa/peminjaman', [PeminjamanController::class, 'store'])
    ->name('mahasiswa.peminjaman.store');

Route::get('/mahasiswa/jadwal', function () {
    $mulaiPekan = Carbon::today()->startOfDay();
    $selesaiPekan = Carbon::today()->addDays(6)->endOfDay();

    $barangs = Barang::orderBy('nama_barang')->get();

    $peminjamans = Peminjaman::with(['barang', 'user'])
        ->whereIn('status', ['Pending', 'Disetujui'])
        ->where('waktu_mulai', '<=', $selesaiPekan)
        ->where('batas_pengembalian', '>=', $mulaiPekan)
        ->get();

    return view('mahasiswa.peminjaman.index', compact('barangs', 'peminjamans'));
});

Route::get('/mahasiswa/riwayat', function () {
    $riwayats = Peminjaman::with('barang')
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

    return view('mahasiswa.riwayat.index', compact('riwayats'));
})->name('mahasiswa.riwayat.index');

Route::delete('/mahasiswa/peminjaman/{id}/batal', [PeminjamanController::class, 'batal'])
    ->name('mahasiswa.peminjaman.batal');



Route::delete('/mahasiswa/peminjaman/{id}/batal', [PeminjamanController::class, 'batal'])
    ->name('mahasiswa.peminjaman.batal');

Route::middleware(['auth'])->group(function () {
    Route::get('/mahasiswa/notifikasi', function () {
        abort_unless(Auth::user()->role === 'mahasiswa', 403);

        $userId = Auth::id();
        $now = now();

        // 1. Terlambat mengembalikan (tetap tampil dan tetap dihitung sampai dikembalikan)
        $terlambats = Peminjaman::with('barang')
            ->where('user_id', $userId)
            ->where('status', 'Disetujui')
            ->whereNull('waktu_pengembalian')
            ->whereNotNull('batas_pengembalian')
            ->where('batas_pengembalian', '<', $now)
            ->orderBy('batas_pengembalian', 'asc')
            ->get();

        // 2. Pengajuan diterima (tetap tampil di halaman notifikasi)
        $diterimas = Peminjaman::with('barang')
            ->where('user_id', $userId)
            ->where('status', 'Disetujui')
            ->whereNull('waktu_pengembalian')
            ->where(function ($q) use ($now) {
                $q->whereNull('batas_pengembalian')
                    ->orWhere('batas_pengembalian', '>=', $now);
            })
            ->latest('updated_at')
            ->get();

        // 3. Pengajuan ditolak (tetap tampil di halaman notifikasi)
        $ditolaks = Peminjaman::with('barang')
            ->where('user_id', $userId)
            ->where('status', 'Ditolak')
            ->latest('updated_at')
            ->take(5)
            ->get();

        // Tandai notif ACC & Ditolak yang belum dibaca agar angkanya berkurang/habis setelah dibuka
        Peminjaman::where('user_id', $userId)
            ->whereNull('notif_dibaca_at')
            ->where(function ($q) use ($now) {
                $q->where('status', 'Ditolak')
                    ->orWhere(function ($q2) use ($now) {
                        $q2->where('status', 'Disetujui')
                            ->whereNull('waktu_pengembalian')
                            ->where(function ($q3) use ($now) {
                                $q3->whereNull('batas_pengembalian')
                                    ->orWhere('batas_pengembalian', '>=', $now);
                            });
                    });
            })
            ->update([
                'notif_dibaca_at' => $now,
            ]);

        // Setelah dibuka, angka ACC & Ditolak menjadi 0; keterlambatan tetap dihitung
        $jumlahNotifikasi = $terlambats->count();

        return view('mahasiswa.notif', compact(
            'terlambats',
            'diterimas',
            'ditolaks',
            'jumlahNotifikasi'
        ));
    })->name('mahasiswa.notif');
});


// ==========================================
// RUTE ADMIN (STAF FAKULTAS)
// ==========================================
Route::get('/admin/dashboard', function () {
    $now = Carbon::now();

    $totalBarang = Barang::count();
    $jumlahMenunggu = Peminjaman::where('status', 'Pending')->count();

    $semuaPeminjamanAktif = Peminjaman::with(['user', 'barang'])
        ->where('status', 'Disetujui')
        ->orderBy('batas_pengembalian', 'asc')
        ->get();

    $sedangDipinjam = $semuaPeminjamanAktif->count();

    $jumlahTerlambat = $semuaPeminjamanAktif->filter(function ($item) use ($now) {
        return $item->batas_pengembalian && $now->gt(Carbon::parse($item->batas_pengembalian));
    })->count();

    $peminjamanAktif = $semuaPeminjamanAktif->take(5);

    return view('admin.index', compact(
        'totalBarang',
        'jumlahMenunggu',
        'sedangDipinjam',
        'jumlahTerlambat',
        'peminjamanAktif'
    ));
})->name('admin.dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/barang', [BarangController::class, 'index'])->name('admin.barang.index');
    Route::post('/admin/barang', [BarangController::class, 'store'])->name('admin.barang.store');
    Route::put('/admin/barang/{id}', [BarangController::class, 'update'])->name('admin.barang.update');
    Route::delete('/admin/barang/{id}', [BarangController::class, 'destroy'])->name('admin.barang.destroy');
});

Route::get('/admin/pengajuan', function () {

    Peminjaman::where('status', 'Pending')
        ->where('waktu_mulai', '<=', now())
        ->update([
            'status' => 'Ditolak',
            'alasan_penolakan' => 'Ditolak otomatis karena waktu peminjaman telah tiba/terlewati sebelum disetujui admin.',
        ]);

    $pengajuans = Peminjaman::with(['user', 'barang'])
        ->where('status', 'Pending')
        ->orderBy('created_at', 'asc') // Urutkan dari yang paling awal mengajukan
        ->get()
        ->groupBy('barang_id')
        ->sortByDesc(fn($group) => $group->max('created_at')) // Barang yang baru diajukan tetap paling atas
        ->flatten(1);

    return view('admin.pengajuan.index', compact('pengajuans'));
})->middleware('auth');

Route::post('/admin/pengajuan/{id}/setujui', [PeminjamanController::class, 'setujui'])
    ->name('admin.pengajuan.setujui');

Route::post('/admin/pengajuan/{id}/tolak', [PeminjamanController::class, 'tolak'])
    ->name('admin.pengajuan.tolak');

Route::get('/admin/monitoring', function () {
    $now = Carbon::now();

    $monitorings = Peminjaman::with(['user', 'barang'])
        ->where('status', 'Disetujui')
        ->orderBy('batas_pengembalian', 'asc')
        ->get();

    $jumlahTerlambat = $monitorings->filter(function ($item) use ($now) {
        return $item->batas_pengembalian && $now->gt(Carbon::parse($item->batas_pengembalian));
    })->count();

    return view('admin.monitoring.index', compact('monitorings', 'jumlahTerlambat'));
});

Route::post('/admin/monitoring/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])
    ->name('admin.monitoring.kembalikan');

Route::get('/admin/riwayat', function () {
    $riwayats = Peminjaman::with(['user', 'barang'])
        ->whereIn('status', ['Disetujui', 'Dikembalikan', 'Ditolak'])
        ->latest()
        ->get();

    return view('admin.riwayat.index', compact('riwayats'));
})->name('admin.riwayat.index');
Route::middleware(['auth'])->group(function () {

    Route::get('/admin/notifikasi', function () {

        // Pastikan hanya admin yang bisa mengakses
        abort_unless(Auth::user()->role === 'admin', 403);

        // Ambil peminjaman yang terlambat
        $notifikasis = Peminjaman::with(['user', 'barang'])
            ->where('status', 'Disetujui')
            ->whereNotNull('batas_pengembalian')
            ->where('batas_pengembalian', '<', now())
            ->orderBy('batas_pengembalian', 'asc')
            ->get();

        $jumlahNotifikasi = $notifikasis->count();

        return view('admin.notif', compact(
            'notifikasis',
            'jumlahNotifikasi'
        ));
    })->name('admin.notif');
});

// ==========================================
// RUTE SUPER ADMIN
// ==========================================
Route::get('/superadmin/dashboard', function () {
    $totalPengguna = User::count();
    $totalMahasiswa = User::where('role', 'mahasiswa')->count();
    $totalAdmin = User::where('role', 'admin')->count();
    $totalSuperAdmin = User::where('role', 'super_admin')->count();

    return view('superadmin.index', compact(
        'totalPengguna',
        'totalMahasiswa',
        'totalAdmin',
        'totalSuperAdmin'
    ));
})->name('superadmin.dashboard');

Route::get('/superadmin/kelola-pengguna', [UserController::class, 'index'])
    ->name('superadmin.users.index');
Route::post('/superadmin/kelola-pengguna', [UserController::class, 'store'])
    ->name('superadmin.users.store');
Route::put('/superadmin/kelola-pengguna/{id}', [UserController::class, 'update'])
    ->name('superadmin.users.update');
Route::delete('/superadmin/kelola-pengguna/{id}', [UserController::class, 'destroy'])
    ->name('superadmin.users.destroy');

