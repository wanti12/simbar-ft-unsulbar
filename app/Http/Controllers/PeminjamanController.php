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
        $this->bersihkanPengajuanKadaluarsa();

        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'waktu_mulai' => 'required|date',
            'batas_pengembalian' => 'required|date|after:waktu_mulai',
            'keperluan' => 'required|string|max:1000',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($barang->kondisi === 'Perbaikan') {
            return back()->with('error', 'Barang sedang dalam perbaikan sehingga tidak dapat dipinjam.');
        }

        $bentrokJadwal = Peminjaman::where('barang_id', $barang->id)
            ->whereIn('status', ['Disetujui', 'Dipinjam'])
            ->where('waktu_mulai', '<', $request->batas_pengembalian)
            ->where('batas_pengembalian', '>', $request->waktu_mulai)
            ->exists();

        if ($bentrokJadwal) {
            return back()->with('error', 'Rentang waktu yang dipilih bentrok dengan jadwal peminjaman yang sudah disetujui pada barang ini.');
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
        $this->bersihkanPengajuanKadaluarsa();

        return DB::transaction(function () use ($id) {
            $peminjaman = Peminjaman::with('barang')->lockForUpdate()->findOrFail($id);

            if ($peminjaman->barang && $peminjaman->barang->kondisi === 'Perbaikan') {
                return back()->with('error', 'Gagal menyetujui: barang sedang dalam perbaikan.');
            }

            // Cegah jika sudah ada peminjaman Disetujui / Dipinjam lain yang rentang waktunya beririsan
            $sudahAktifBentrok = Peminjaman::where('barang_id', $peminjaman->barang_id)
                ->where('id', '!=', $peminjaman->id)
                ->whereIn('status', ['Disetujui', 'Dipinjam'])
                ->where('waktu_mulai', '<', $peminjaman->batas_pengembalian)
                ->where('batas_pengembalian', '>', $peminjaman->waktu_mulai)
                ->exists();

            if ($sudahAktifBentrok) {
                return back()->with('error', 'Gagal menyetujui: rentang waktu pengajuan ini bentrok dengan peminjaman yang sudah disetujui.');
            }

            // Setujui pengajuan yang dipilih
            $peminjaman->update([
                'status' => 'Disetujui',
                'alasan_penolakan' => null,
            ]);

            if ($peminjaman->barang) {
                $peminjaman->barang->update([
                    'status' => 'Dipinjam',
                ]);
            }

            // Tolak otomatis HANYA pengajuan Pending lain pada barang yang sama yang rentang waktunya beririsan
            Peminjaman::where('barang_id', $peminjaman->barang_id)
                ->where('id', '!=', $peminjaman->id)
                ->where('status', 'Pending')
                ->where('waktu_mulai', '<', $peminjaman->batas_pengembalian)
                ->where('batas_pengembalian', '>', $peminjaman->waktu_mulai)
                ->update([
                    'status' => 'Ditolak',
                    'alasan_penolakan' => 'Ditolak otomatis karena jadwal peminjaman bentrok dengan pengajuan lain yang telah disetujui.',
                ]);

            return back()->with('success', 'Pengajuan peminjaman berhasil disetujui dan pengajuan lain dengan jam yang bentrok otomatis ditolak.');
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
            $masihAdaAktif = Peminjaman::where('barang_id', $peminjaman->barang_id)
                ->whereIn('status', ['Disetujui', 'Dipinjam'])
                ->exists();

            if (! $masihAdaAktif) {
                $peminjaman->barang->update([
                    'status' => 'Tersedia',
                ]);
            }
        }

        return back()->with('success', 'Pengembalian barang berhasil dikonfirmasi.');
    }

    public function bersihkanPengajuanKadaluarsa(): void
    {
        Peminjaman::where('status', 'Pending')
            ->where('waktu_mulai', '<=', now())
            ->update([
                'status' => 'Ditolak',
                'alasan_penolakan' => 'Ditolak otomatis karena waktu peminjaman telah tiba/terlewati sebelum disetujui admin.',
            ]);
    }
}