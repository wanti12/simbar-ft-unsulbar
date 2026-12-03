<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // 1. Tampilkan Data Barang di Halaman Admin
    public function index()
    {
        $barangs = Barang::latest()->get();
        return view('admin.barang.index', compact('barangs'));
    }

    // 2. Simpan Data Barang Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'deskripsi'   => 'required|string',
            'kondisi'     => 'required|in:Baik,Cukup,Perbaikan',
            'status'      => 'required|in:Tersedia,Dipinjam',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $namaGambar = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaGambar = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/barang'), $namaGambar);
        }

        $lastBarang = Barang::latest()->first();
        $nextId = $lastBarang ? $lastBarang->id + 1 : 1;
        $kodeBarang = 'SIMBAR-BRG-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        Barang::create([
            'kode_barang' => $kodeBarang,
            'nama_barang' => $request->nama_barang,
            'deskripsi'   => $request->deskripsi,
            'kondisi'     => $request->kondisi,
            'status'      => $request->status,
            'lokasi'      => 'Ruang Staff Fakultas Teknik',
            'gambar'      => $namaGambar,
        ]);

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'deskripsi'   => 'required|string',
            'kondisi'     => 'required|in:Baik,Cukup,Perbaikan',
            'status'      => 'required|in:Tersedia,Dipinjam',
            'lokasi'      => 'required|string|max:100', // <-- Validasi lokasi
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = [
            'nama_barang' => $request->nama_barang,
            'deskripsi'   => $request->deskripsi,
            'kondisi'     => $request->kondisi,
            'status'      => $request->status,
            'lokasi'      => $request->lokasi, // <-- Update lokasi
        ];

        if ($request->hasFile('gambar')) {
            if ($barang->gambar && file_exists(public_path('storage/barang/' . $barang->gambar))) {
                unlink(public_path('storage/barang/' . $barang->gambar));
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/barang'), $namaGambar);
            $data['gambar'] = $namaGambar;
        }

        $barang->update($data);

        return redirect()->route('admin.barang.index')->with('success', 'Data barang berhasil diperbarui!');
    }

    // 4. Hapus Data Barang
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}
