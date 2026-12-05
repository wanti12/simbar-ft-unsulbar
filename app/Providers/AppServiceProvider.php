<?php

namespace App\Providers;

use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Mengirim jumlah notifikasi ke header secara global
        View::composer('header', function ($view) {
            $jumlahNotifikasi = 0;

            if (Auth::check()) {
                $now = now();

                if (Auth::user()->role === 'admin') {
                    $jumlahNotifikasi = Peminjaman::where('status', 'Disetujui')
                        ->whereNull('waktu_pengembalian')
                        ->whereNotNull('batas_pengembalian')
                        ->where('batas_pengembalian', '<', $now)
                        ->count();
                } elseif (Auth::user()->role === 'mahasiswa') {
                    $userId = Auth::id();

                    // 1. Keterlambatan: tetap terhitung sampai barang dikembalikan/dikonfirmasi admin
                    $terlambatCount = Peminjaman::where('user_id', $userId)
                        ->where('status', 'Disetujui')
                        ->whereNull('waktu_pengembalian')
                        ->whereNotNull('batas_pengembalian')
                        ->where('batas_pengembalian', '<', $now)
                        ->count();

                    // 2. ACC & Ditolak yang belum dibaca (notif_dibaca_at masih null)
                    $belumDibacaCount = Peminjaman::where('user_id', $userId)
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
                        ->count();

                    $jumlahNotifikasi = $terlambatCount + $belumDibacaCount;
                }
            }

            $view->with('jumlahNotifikasi', $jumlahNotifikasi);
        });
    }
}