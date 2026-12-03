@extends('admin.master')

@section('title', 'Dashboard Admin - SIMBAR FT-UNSULBAR')

@section('content')
    @php
        use Carbon\Carbon;
        $now = Carbon::now();
        $listAktif = $peminjamanAktif ?? collect();
    @endphp

    <div class="space-y-6">

        <!-- Header Section Sesuai Referensi -->
        <div>
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">Ringkasan monitoring</h2>
        </div>

        <!-- 4 Kotak Ringkasan Statistik (Atas) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

            <!-- Card 1 -->
            <div
                class="bg-white/95 backdrop-blur-xl border border-gray-200/80 rounded-3xl p-6 shadow-xl space-y-2 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
                <h3 class="text-3xl font-black text-gray-900">{{ $totalBarang ?? 0 }}</h3>
                <p class="text-xs text-gray-600 font-medium">Total barang terdaftar</p>
            </div>

            <!-- Card 2 -->
            <div
                class="bg-white/95 backdrop-blur-xl border border-gray-200/80 rounded-3xl p-6 shadow-xl space-y-2 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
                <h3 class="text-3xl font-black text-gray-900">{{ $jumlahMenunggu ?? 0 }}</h3>
                <p class="text-xs text-gray-600 font-medium">Pengajuan menunggu persetujuan</p>
            </div>

            <!-- Card 3 -->
            <div
                class="bg-white/95 backdrop-blur-xl border border-gray-200/80 rounded-3xl p-6 shadow-xl space-y-2 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
                <h3 class="text-3xl font-black text-gray-900">{{ $sedangDipinjam ?? 0 }}</h3>
                <p class="text-xs text-gray-600 font-medium">Sedang dipinjam</p>
            </div>

            <!-- Card 4 (Merah / Terlambat) -->
            <div
                class="bg-white/95 backdrop-blur-xl border border-gray-200/80 rounded-3xl p-6 shadow-xl space-y-2 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
                <h3 class="text-3xl font-black text-rose-600">{{ $jumlahTerlambat ?? 0 }}</h3>
                <p class="text-xs text-gray-600 font-medium">Terlambat dikembalikan</p>
            </div>

        </div>

        <!-- Banner Peringatan Merah -->
        @if (($jumlahTerlambat ?? 0) > 0)
            <div
                class="bg-rose-100/80 border border-rose-300 text-rose-700 px-5 py-3.5 rounded-2xl text-xs font-semibold shadow-sm flex items-center gap-2">
                <span>⚠️ {{ $jumlahTerlambat }} barang telah melewati batas waktu pengembalian dan belum dikonfirmasi
                    kembali.</span>
            </div>
        @endif

        <!-- Tabel Daftar Peminjaman Aktif -->
        <div class="bg-white/95 backdrop-blur-xl border border-gray-200/80 rounded-3xl p-6 shadow-xl space-y-4">

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-separate border-spacing-y-3">
                    <thead>
                        <tr class="text-gray-500 font-bold uppercase tracking-wider text-[11px] border-b border-gray-200">
                            <th class="py-3 px-4">Barang</th>
                            <th class="py-3 px-4">Peminjam</th>
                            <th class="py-3 px-4">Batas kembali</th>
                            <th class="py-3 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="font-medium text-gray-700">
                        @forelse ($listAktif as $item)
                            @php
                                $namaBarang = $item->barang->nama_barang ?? 'Barang';
                                $namaPeminjam = $item->user->name ?? 'Mahasiswa';
                                $nimPeminjam = $item->user->nim ?? '-';
                                $batas = $item->batas_pengembalian ? Carbon::parse($item->batas_pengembalian) : null;
                                $batasFmt = $batas ? $batas->format('d M, H.i') : '-';
                                $isTerlambat = $batas && $now->gt($batas);
                            @endphp

                            <tr
                                class="bg-white rounded-2xl border border-gray-200/80 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:scale-[1.005] hover:shadow-lg hover:shadow-brand-800/10 hover:border-brand-800/30 group">
                                <td
                                    class="py-4 px-4 rounded-l-2xl font-bold text-gray-900 group-hover:text-brand-800 transition-colors">
                                    {{ $namaBarang }}
                                </td>
                                <td class="py-4 px-4 font-semibold text-gray-800">
                                    {{ $namaPeminjam }} - {{ $nimPeminjam }}
                                </td>
                                <td class="py-4 px-4 text-gray-600">
                                    {{ $batasFmt }}
                                </td>
                                <td class="py-4 px-4 rounded-r-2xl">
                                    @if ($isTerlambat)
                                        <span
                                            class="inline-flex items-center gap-1.5 bg-rose-100/80 text-rose-700 border border-rose-300/60 px-3 py-1 rounded-full text-[11px] font-bold shadow-xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600 animate-pulse"></span>
                                            Terlambat
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 bg-blue-100/80 text-blue-700 border border-blue-300/60 px-3 py-1 rounded-full text-[11px] font-bold shadow-xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                            Berjalan
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"
                                    class="py-8 text-center text-gray-500 font-medium bg-white rounded-2xl border border-gray-200/80">
                                    Belum ada peminjaman aktif saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
