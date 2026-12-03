<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;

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
                if (Auth::user()->role === 'admin') {
                    $jumlahNotifikasi = Peminjaman::where('status', 'Disetujui')
                        ->whereNotNull('batas_pengembalian')
                        ->where('batas_pengembalian', '<', now())
                        ->count();
                } elseif (Auth::user()->role === 'mahasiswa') {
                    $jumlahNotifikasi = Peminjaman::where('user_id', Auth::id())
                        ->where('status', 'Disetujui')
                        ->count();
                }
            }

            $view->with('jumlahNotifikasi', $jumlahNotifikasi);
        });
    }
}