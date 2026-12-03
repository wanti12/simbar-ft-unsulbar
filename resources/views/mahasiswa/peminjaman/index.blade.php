@extends('mahasiswa.master')

@section('title', 'Jadwal Peminjaman Barang - SIMBAR FT-UNSUB')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div>
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">Jadwal peminjaman</h2>
        </div>

        <!-- Card Container Utama -->
        <div class="bg-white/90 backdrop-blur-md border border-gray-300/80 rounded-3xl p-6 shadow-xl space-y-5">
            
            @php
                use Carbon\Carbon;
                Carbon::setLocale('id');
                
                $mulaiPekan = Carbon::today();
                $selesaiPekan = Carbon::today()->addDays(6);
                
                if ($mulaiPekan->month === $selesaiPekan->month) {
                    $teksPekan = "Pekan " . $mulaiPekan->format('j') . "–" . $selesaiPekan->format('j F Y');
                    $badgePekan = $mulaiPekan->format('j') . "–" . $selesaiPekan->format('j M Y');
                } else {
                    $teksPekan = "Pekan " . $mulaiPekan->format('j F') . " – " . $selesaiPekan->format('j F Y');
                    $badgePekan = $mulaiPekan->format('j M') . "–" . $selesaiPekan->format('j M Y');
                }

                $hariList = [];
                for ($i = 0; $i < 7; $i++) {
                    $hariList[] = $mulaiPekan->copy()->addDays($i);
                }
            @endphp

            <!-- Sub-teks Keterangan -->
            <p class="text-sm text-gray-700">Cek ketersediaan sebelum mengajukan. {{ $teksPekan }}.</p>

            <!-- Baris Filter & Widget Tanggal -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <!-- Dropdown Filter Barang -->
                <div class="relative w-full sm:w-72">
                    <select id="filterBarangJadwal" onchange="filterJadwalBarang()"
                        class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-xl text-xs font-bold text-gray-800 focus:outline-none focus:border-brand-800 shadow-sm cursor-pointer">
                        <option value="all">Semua Barang</option>
                        @foreach(($barangs ?? collect()) as $item)
                            <option value="barang-{{ $item->id }}">
                                {{ $item->nama_barang }} ({{ $item->kode_barang }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Badge / Kotak Rentang Tanggal Kanan -->
                <div class="px-4 py-2 bg-white border border-gray-300 rounded-xl shadow-sm text-xs font-bold text-gray-800 text-center">
                    {{ $badgePekan }}
                </div>
            </div>

            <!-- Judul Tabel -->
            <h3 class="text-xs font-bold text-gray-800 pt-2">Jadwal minggu ini untuk barang terpilih</h3>

            <!-- Timetable Matrix Schedule -->
            <div class="overflow-x-auto">
                <table class="w-full text-center text-xs border-separate border-spacing-y-2 min-w-[700px]">
                    <thead>
                        <tr class="text-gray-700 font-bold uppercase tracking-wider text-[11px] bg-gray-200/80">
                            <th class="py-3 px-4 text-left border border-gray-300 rounded-l-xl w-48">Barang</th>
                            @foreach($hariList as $index => $tgl)
                                <th class="py-3 px-2 border border-gray-300 {{ $index === 6 ? 'rounded-r-xl' : '' }}">
                                    {{ $tgl->isoFormat('ddd D') }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody class="font-medium text-gray-700">
                        @forelse(($barangs ?? collect()) as $barang)
                            <tr data-barang-row="barang-{{ $barang->id }}"
                                class="transition-all duration-300 hover:-translate-y-1 hover:scale-[1.01] hover:shadow-lg hover:shadow-brand-800/10 group">
                                <td class="py-3 px-4 text-left font-bold text-gray-900 border border-gray-300 bg-white rounded-l-xl">
                                    <div class="leading-tight">
                                        <div>{{ $barang->nama_barang }}</div>
                                        <span class="text-[10px] font-semibold text-gray-400">{{ $barang->kode_barang }}</span>
                                    </div>
                                </td>

                                @foreach($hariList as $index => $tgl)
                                    @php
                                        $awalHari = $tgl->copy()->startOfDay();
                                        $akhirHari = $tgl->copy()->endOfDay();

                                        $jadwalHari = ($peminjamans ?? collect())->first(function ($p) use ($barang, $awalHari, $akhirHari) {
                                            return (int) $p->barang_id === (int) $barang->id
                                                && Carbon::parse($p->waktu_mulai)->lte($akhirHari)
                                                && Carbon::parse($p->batas_pengembalian)->gte($awalHari);
                                        });

                                        $isLast = $index === 6;
                                    @endphp

                                    <td class="border border-gray-300 bg-white {{ $jadwalHari ? 'p-1' : 'text-gray-400' }} {{ $isLast ? 'rounded-r-xl' : '' }}">
                                        @if($jadwalHari)
                                            @php
                                                $jamMulai = Carbon::parse($jadwalHari->waktu_mulai)->format('H:i');
                                                $jamSelesai = Carbon::parse($jadwalHari->batas_pengembalian)->format('H:i');
                                                $isTerlambat = $jadwalHari->status === 'Disetujui' && now()->gt(Carbon::parse($jadwalHari->batas_pengembalian));

                                                if ($isTerlambat) {
                                                    $badgeClass = 'bg-rose-100/80 border-rose-300 text-rose-800 animate-pulse';
                                                    $labelTeks = 'Terlambat';
                                                } elseif ($jadwalHari->status === 'Disetujui') {
                                                    $badgeClass = 'bg-amber-100/80 border-amber-300 text-amber-900';
                                                    $labelTeks = $jamMulai . '-' . $jamSelesai;
                                                } else {
                                                    $badgeClass = 'bg-blue-100/80 border-blue-300 text-blue-900';
                                                    $labelTeks = $jamMulai . '-' . $jamSelesai;
                                                }
                                            @endphp
                                            <div title="{{ $jadwalHari->user->name ?? 'Mahasiswa' }} ({{ $jadwalHari->status }})"
                                                class="w-full h-full min-h-[38px] {{ $badgeClass }} border rounded-lg font-bold flex items-center justify-center text-[11px] transition-transform duration-300 hover:scale-105">
                                                {{ $labelTeks }}
                                            </div>
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-6 px-4 text-center text-gray-500 bg-white border border-gray-300 rounded-xl">
                                    Belum ada data barang untuk ditampilkan pada jadwal.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Legend Status Keterangan -->
            <div class="pt-2 flex flex-wrap items-center gap-6 text-xs font-semibold text-gray-700">
                <div class="flex items-center gap-2">
                    <span class="w-3.5 h-3.5 rounded-sm border border-gray-300 bg-white shadow-sm"></span>
                    <span>Tersedia</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3.5 h-3.5 rounded-sm border border-amber-400 bg-amber-100 shadow-sm"></span>
                    <span>Disetujui/Dipinjam</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3.5 h-3.5 rounded-sm border border-rose-400 bg-rose-100 shadow-sm"></span>
                    <span>Terlambat</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3.5 h-3.5 rounded-sm border border-blue-400 bg-blue-100 shadow-sm"></span>
                    <span>Diajukan</span>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function filterJadwalBarang() {
            const select = document.getElementById('filterBarangJadwal');
            if (!select) return;

            const selectedValue = select.value;
            const rows = document.querySelectorAll('tr[data-barang-row]');

            rows.forEach((row) => {
                if (selectedValue === 'all' || row.getAttribute('data-barang-row') === selectedValue) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
@endpush