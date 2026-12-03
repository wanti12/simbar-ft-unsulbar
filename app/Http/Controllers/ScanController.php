<?php

namespace App\Http\Controllers;
use App\Models\Barang;
use App\Models\Peminjaman;

class ScanController extends Controller
{
    public function handleScan($kode)
    {
        // Cari barang berdasarkan kode QR
        $barang = Barang::where('kode_barang', $kode)->first();

        if (!$barang) {
            abort(404, 'Barang tidak ditemukan di sistem SIMBAR.');
        }

        // Cari peminjaman aktif dari barang tersebut
        $peminjaman = Peminjaman::with('user')
            ->where('barang_id', $barang->id)
            ->where('status', 'Disetujui')
            ->latest('waktu_mulai')
            ->first();

        return view('public.scan-guest', compact(
            'barang',
            'peminjaman'
        ));
    }
}
