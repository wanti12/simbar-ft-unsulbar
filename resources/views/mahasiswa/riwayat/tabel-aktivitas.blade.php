<!-- Notifikasi Berhasil / Error (misal setelah batalkan pengajuan) -->
@if (session('success'))
    <div class="mb-4 bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-xl text-xs font-bold">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 bg-rose-100 border border-rose-400 text-rose-800 px-4 py-3 rounded-xl text-xs font-bold">
        {{ session('error') }}
    </div>
@endif

<!-- Tabel 3D Glassmorphic (Desktop View) -->
<div class="hidden md:block bg-white/90 backdrop-blur-md border border-gray-300/80 rounded-3xl p-5 shadow-xl w-full">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs border-separate border-spacing-y-3">
            <thead>
                <tr class="text-gray-500 font-bold uppercase tracking-wider text-[11px] border-b border-gray-200">
                    <th class="py-3 px-5 text-left">Barang</th>
                    <th class="py-3 px-4 text-left">Waktu</th>
                    <th class="py-3 px-4 text-left">Status</th>
                    <th class="py-3 px-5 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="font-medium text-gray-700">
                @forelse(($riwayats ?? collect()) as $item)
                    @php
                        $namaBarang = $item->barang->nama_barang ?? 'Barang';
                        $mulai = $item->waktu_mulai ? \Carbon\Carbon::parse($item->waktu_mulai) : null;
                        $kembali = $item->batas_pengembalian ? \Carbon\Carbon::parse($item->batas_pengembalian) : null;

                        if ($mulai && $kembali && $mulai->isSameDay($kembali)) {
                            $teksWaktu = $mulai->format('d M Y, H:i') . ' - ' . $kembali->format('H:i');
                        } elseif ($mulai && $kembali) {
                            $teksWaktu = $mulai->format('d M') . ' - ' . $kembali->format('d M Y');
                        } elseif ($mulai) {
                            $teksWaktu = $mulai->format('d M Y, H:i');
                        } else {
                            $teksWaktu = '-';
                        }
                    @endphp

                    <tr
                        class="bg-white rounded-2xl border border-gray-200/80 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg group">
                        <td
                            class="py-4 px-5 rounded-l-2xl text-left font-bold text-gray-900 group-hover:text-brand-800 transition-colors">
                            {{ $namaBarang }}
                        </td>
                        <td class="py-4 px-4 text-gray-600 font-medium">
                            {{ $teksWaktu }}
                        </td>
                        <td class="py-4 px-4">
                            @if ($item->status === 'Dikembalikan')
                                <span
                                    class="inline-flex items-center gap-1.5 bg-emerald-100/80 text-emerald-800 border border-emerald-300/60 px-3 py-1 rounded-full text-[11px] font-bold shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    Dikembalikan
                                </span>
                            @elseif ($item->status === 'Disetujui')
                                <span
                                    class="inline-flex items-center gap-1.5 bg-amber-100/80 text-amber-800 border border-amber-300/60 px-3 py-1 rounded-full text-[11px] font-bold shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                    Disetujui / Dipinjam
                                </span>
                            @elseif ($item->status === 'Pending')
                                <span
                                    class="inline-flex items-center gap-1.5 bg-blue-100/80 text-blue-800 border border-blue-300/60 px-3 py-1 rounded-full text-[11px] font-bold shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                                    Diajukan
                                </span>
                            @elseif ($item->status === 'Ditolak')
                                <span
                                    class="inline-flex items-center gap-1.5 bg-rose-100/80 text-rose-800 border border-rose-300/60 px-3 py-1 rounded-full text-[11px] font-bold shadow-xs">
                                    Ditolak{{ !empty($item->alasan_penolakan) ? ' - ' . $item->alasan_penolakan : '' }}
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-1.5 bg-gray-200/80 text-gray-800 border border-gray-300 px-3 py-1 rounded-full text-[11px] font-bold shadow-xs">
                                    {{ $item->status }}
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-5 rounded-r-2xl">
                            @if ($item->status === 'Pending')
                                <form action="{{ route('mahasiswa.peminjaman.batal', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="btn-3d inline-flex items-center justify-center bg-gradient-to-r from-rose-600 to-red-700 hover:from-rose-700 hover:to-red-800 text-white font-bold px-4 py-1.5 rounded-xl text-xs shadow-md shadow-rose-600/20 transition-all cursor-pointer">
                                        Batalkan
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 font-bold">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4"
                            class="py-8 text-center text-gray-500 font-medium bg-white rounded-2xl border border-gray-200/80">
                            Belum ada riwayat pengajuan atau peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Card View (Mobile Layout Responsif) -->
<div class="grid grid-cols-1 gap-4 md:hidden w-full">
    @forelse(($riwayats ?? collect()) as $item)
        @php
            $namaBarang = $item->barang->nama_barang ?? 'Barang';
            $mulai = $item->waktu_mulai ? \Carbon\Carbon::parse($item->waktu_mulai) : null;
            $kembali = $item->batas_pengembalian ? \Carbon\Carbon::parse($item->batas_pengembalian) : null;

            if ($mulai && $kembali && $mulai->isSameDay($kembali)) {
                $teksWaktu = $mulai->format('d M Y, H:i') . ' - ' . $kembali->format('H:i');
            } elseif ($mulai && $kembali) {
                $teksWaktu = $mulai->format('d M') . ' - ' . $kembali->format('d M Y');
            } elseif ($mulai) {
                $teksWaktu = $mulai->format('d M Y, H:i');
            } else {
                $teksWaktu = '-';
            }
        @endphp

        <div class="bg-white border border-gray-200/80 rounded-2xl p-4 shadow-sm space-y-3">
            <div class="flex items-center justify-between gap-2">
                <span class="font-bold text-gray-900 text-sm">{{ $namaBarang }}</span>

                @if ($item->status === 'Dikembalikan')
                    <span
                        class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Dikembalikan</span>
                @elseif ($item->status === 'Disetujui')
                    <span
                        class="bg-amber-100 text-amber-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Disetujui</span>
                @elseif ($item->status === 'Pending')
                    <span
                        class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Diajukan</span>
                @elseif ($item->status === 'Ditolak')
                    <span
                        class="bg-rose-100 text-rose-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Ditolak</span>
                @else
                    <span
                        class="bg-gray-200 text-gray-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full">{{ $item->status }}</span>
                @endif
            </div>

            <p class="text-xs text-gray-500">Waktu: {{ $teksWaktu }}</p>

            @if ($item->status === 'Ditolak' && !empty($item->alasan_penolakan))
                <p class="text-[11px] text-rose-600 italic">Keterangan: {{ $item->alasan_penolakan }}</p>
            @endif

            @if ($item->status === 'Pending')
                <div class="pt-2 border-t border-gray-100 flex justify-end">
                    <form action="{{ route('mahasiswa.peminjaman.batal', $item->id) }}" method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="btn-3d bg-rose-600 text-white font-bold px-4 py-1.5 rounded-xl text-xs shadow-sm cursor-pointer">
                            Batalkan
                        </button>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <div class="bg-white border border-gray-200/80 rounded-2xl p-6 text-center text-xs text-gray-500 font-medium">
            Belum ada riwayat pengajuan atau peminjaman.
        </div>
    @endforelse
</div>
