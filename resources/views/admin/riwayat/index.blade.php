@extends('admin.master')

@section('title', 'Riwayat Peminjaman - SIMBAR FT-UNSULBAR')

@section('content')
    @php
        use Carbon\Carbon;
        $listRiwayat = $riwayats ?? collect();
    @endphp

    <div class="space-y-6">
        
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Riwayat Peminjaman & Pengembalian</h2>
            </div>
        </div>

        <!-- Tabel Riwayat 3D Glassmorphic -->
        <div class="bg-white/95 backdrop-blur-xl border border-gray-200/80 rounded-3xl p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <h3 class="text-base font-black text-gray-900 tracking-tight">Arsip Aktivitas Peminjaman</h3>
                <span class="text-xs font-bold text-gray-500 bg-gray-100 px-3 py-1 rounded-xl">
                    Total: {{ $listRiwayat->count() }} Riwayat
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-separate border-spacing-y-3">
                    <thead>
                        <tr class="text-gray-500 font-bold uppercase tracking-wider text-[11px]">
                            <th class="py-2.5 px-4">Barang</th>
                            <th class="py-2.5 px-4">Peminjam</th>
                            <th class="py-2.5 px-4">Jadwal Pinjam</th>
                            <th class="py-2.5 px-4">Waktu Dikembalikan</th>
                            <th class="py-2.5 px-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="font-medium text-gray-700">
                        @forelse ($listRiwayat as $item)
                            @php
                                $namaBarang = $item->barang->nama_barang ?? 'Barang';
                                $namaPeminjam = $item->user->name ?? 'Mahasiswa';
                                $nimPeminjam = $item->user->nim ?? '-';

                                $mulai = $item->waktu_mulai ? Carbon::parse($item->waktu_mulai) : null;
                                $batas = $item->batas_pengembalian ? Carbon::parse($item->batas_pengembalian) : null;
                                $kembali = $item->waktu_pengembalian ? Carbon::parse($item->waktu_pengembalian) : null;

                                if ($mulai && $batas && $mulai->isSameDay($batas)) {
                                    $jadwalPinjam = $mulai->format('d M Y');
                                } elseif ($mulai && $batas) {
                                    $jadwalPinjam = $mulai->format('d') . '-' . $batas->format('d M Y');
                                } else {
                                    $jadwalPinjam = '-';
                                }

                                $waktuDikembalikanText = $kembali ? $kembali->format('d M, H:i') : '-';
                                $isBelumKembali = $item->status === 'Disetujui' && !$kembali;
                            @endphp

                            <tr class="{{ $isBelumKembali ? 'bg-rose-50/20 hover:bg-white rounded-2xl border border-rose-200/80' : 'bg-white/80 hover:bg-white rounded-2xl border border-gray-200/70 hover:border-brand-800/40' }} shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg group">
                                <td class="py-4 px-4 rounded-l-2xl font-bold text-gray-900 group-hover:text-brand-800 transition-colors">
                                    {{ $namaBarang }}
                                </td>
                                <td class="py-4 px-4 font-semibold text-gray-800">
                                    {{ $namaPeminjam }} - {{ $nimPeminjam }}
                                </td>
                                <td class="py-4 px-4 text-gray-600 font-medium">
                                    {{ $jadwalPinjam }}
                                </td>
                                <td class="py-4 px-4 {{ $isBelumKembali ? 'text-rose-600 font-bold' : 'text-gray-600 font-medium' }}">
                                    {{ $waktuDikembalikanText }}
                                </td>
                                <td class="py-4 px-4 text-center rounded-r-2xl">
                                    @if ($item->status === 'Dikembalikan')
                                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full font-bold text-[11px] shadow-xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            <span>Selesai</span>
                                        </span>
                                    @elseif ($item->status === 'Disetujui')
                                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 bg-rose-50 text-rose-700 border border-rose-200 rounded-full font-bold text-[11px] shadow-xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600 animate-pulse"></span>
                                            <span>Belum dikembalikan</span>
                                        </span>
                                    @elseif ($item->status === 'Ditolak')
                                        <div class="inline-flex flex-col items-center gap-1">
                                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 bg-gray-100 text-gray-700 border border-gray-300 rounded-full font-bold text-[11px] shadow-xs">
                                                <span>Ditolak</span>
                                            </span>
                                            @if (!empty($item->alasan_penolakan))
                                                <span class="text-[10px] text-rose-600 italic max-w-[200px]">
                                                    {{ $item->alasan_penolakan }}
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 bg-gray-100 text-gray-700 border border-gray-200 rounded-full font-bold text-[11px] shadow-xs">
                                            <span>{{ $item->status }}</span>
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-500 font-medium bg-white rounded-2xl border border-gray-200/80">
                                    Belum ada riwayat peminjaman maupun pengembalian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection