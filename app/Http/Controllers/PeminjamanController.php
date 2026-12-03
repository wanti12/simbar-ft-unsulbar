<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'waktu_mulai' => 'required|date',
            'batas_pengembalian' => 'required|date|after:waktu_mulai',
            'keperluan' => 'required|string|max:1000',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($barang->status !== 'Tersedia') {
            return back()->with('error', 'Barang sedang tidak tersedia untuk dipinjam.');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'barang_id' => $barang->id,
            'waktu_mulai' => $request->waktu_mulai,
            'batas_pengembalian' => $request->batas_pengembalian,
            'keperluan' => $request->keperluan,
            'status' => 'Pending',
        ]);

        return back()->with('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan admin.');
    }

    public function setujui($id)
{
    return DB::transaction(function () use ($id) {
        $peminjaman = Peminjaman::with('barang')->lockForUpdate()->findOrFail($id);

        // Cegah jika sudah ada yang Disetujui di barang & waktu yang bentrok
        $bentrok = Peminjaman::where('barang_id', $peminjaman->barang_id)
            ->where('id', '!=', $peminjaman->id)
            ->where('status', 'Disetujui')
            ->where('waktu_mulai', '<', $peminjaman->batas_pengembalian)
            ->where('batas_pengembalian', '>', $peminjaman->waktu_mulai)
            ->exists();

        if ($bentrok) {
            return back()->with('error', 'Gagal menyetujui: sudah ada peminjaman lain yang disetujui pada jadwal tersebut.');
        }

        // Setujui pengajuan ini
        $peminjaman->update([
            'status' => 'Disetujui',
            'alasan_penolakan' => null,
        ]);

        if ($peminjaman->barang) {
            $peminjaman->barang->update([
                'status' => 'Dipinjam',
            ]);
        }

        // Otomatis tolak pengajuan Pending lain yang barang & waktunya bentrok
        Peminjaman::where('barang_id', $peminjaman->barang_id)
            ->where('id', '!=', $peminjaman->id)
            ->where('status', 'Pending')
            ->where('waktu_mulai', '<', $peminjaman->batas_pengembalian)
            ->where('batas_pengembalian', '>', $peminjaman->waktu_mulai)
            ->update([
                'status' => 'Ditolak',
                'alasan_penolakan' => 'Bentrok dengan jadwal peminjaman lainnya.',
            ]);

        return back()->with('success', 'Pengajuan peminjaman berhasil disetujui.');
    });
}

    public function tolak(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:1000',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'status' => 'Ditolak',
            'alasan_penolakan' => $request->alasan_penolakan,
        ]);

        return back()->with('success', 'Pengajuan peminjaman telah ditolak beserta alasannya.');
    }

    public function index()
    {
        $mulaiPekan = \Carbon\Carbon::today()->startOfDay();
        $selesaiPekan = \Carbon\Carbon::today()->addDays(6)->endOfDay();

        $barangs = Barang::orderBy('nama_barang')->get();

        $peminjamans = Peminjaman::with(['barang', 'user'])
            ->whereIn('status', ['Pending', 'Disetujui'])
            ->where('waktu_mulai', '<=', $selesaiPekan)
            ->where('batas_pengembalian', '>=', $mulaiPekan)
            ->get();

        $riwayatSaya = Peminjaman::with('barang')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('mahasiswa.peminjaman.index', compact('barangs', 'peminjamans', 'riwayatSaya'));
    }

    public function batal($id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())->findOrFail($id);

        if ($peminjaman->status !== 'Pending') {
            return back()->with('error', 'Hanya pengajuan yang masih berstatus Diajukan yang dapat dibatalkan.');
        }

        $peminjaman->delete();

        return back()->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::with('barang')->findOrFail($id);

        $peminjaman->update([
            'status' => 'Dikembalikan',
            'waktu_pengembalian' => now(),
        ]);

        if ($peminjaman->barang) {
            $peminjaman->barang->update([
                'status' => 'Tersedia',
            ]);
        }

        return back()->with('success', 'Pengembalian barang berhasil dikonfirmasi dan status barang kembali Tersedia.');
    }
}
