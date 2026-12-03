@extends('admin.master')

@section('title', 'Monitoring Peminjaman - SIMBAR FT-UNSULBAR')

@section('content')
    @php
        use Carbon\Carbon;
        $now = Carbon::now();
        $listMonitoring = $monitorings ?? collect();
        $totalTerlambat =
            $jumlahTerlambat ??
            $listMonitoring
                ->filter(function ($item) use ($now) {
                    return $item->batas_pengembalian && $now->gt(Carbon::parse($item->batas_pengembalian));
                })
                ->count();
    @endphp

    <div class="space-y-6">

        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Monitoring Peminjaman</h2>
            </div>
        </div>

        <!-- Notifikasi Sukses / Error -->
        @if (session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-xl text-xs font-bold">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-rose-100 border border-rose-400 text-rose-800 px-4 py-3 rounded-xl text-xs font-bold">
                {{ session('error') }}
            </div>
        @endif

        <!-- Alert Banner Peringatan (Muncul jika ada keterlambatan) -->
        @if ($totalTerlambat > 0)
            <div
                class="bg-gradient-to-r from-rose-50 to-orange-50 border border-rose-200/80 rounded-2xl p-4 shadow-sm flex items-center gap-3.5 text-rose-800">
                <div
                    class="w-10 h-10 bg-rose-100 rounded-xl flex items-center justify-center shrink-0 text-rose-600 shadow-inner">
                    <i data-lucide="alert-triangle" class="w-5 h-5 animate-bounce"></i>
                </div>
                <div class="text-xs">
                    <span class="font-black text-sm block">Perhatian!</span>
                    <span>Terdapat <strong>{{ $totalTerlambat }} peminjaman terlambat dikembalikan</strong> yang melewati
                        batas waktu. Harap segera hubungi peminjam.</span>
                </div>
            </div>
        @endif

        <!-- Tabel Daftar Monitoring -->
        <div class="bg-white/95 backdrop-blur-xl border border-gray-200/80 rounded-3xl p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <h3 class="text-base font-black text-gray-900 tracking-tight">Daftar Pemantauan Aset Dipinjam</h3>
                <span class="text-xs font-bold text-gray-500 bg-gray-100 px-3 py-1 rounded-xl">
                    Total: {{ $listMonitoring->count() }} Aktivitas
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-separate border-spacing-y-3">
                    <thead>
                        <tr class="text-gray-500 font-bold uppercase tracking-wider text-[11px]">
                            <th class="py-2.5 px-4">Nama Barang</th>
                            <th class="py-2.5 px-4">Peminjam</th>
                            <th class="py-2.5 px-4">Waktu Pinjam</th>
                            <th class="py-2.5 px-4 text-center">Status</th>
                            <th class="py-2.5 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="font-medium text-gray-700">
                        @forelse ($listMonitoring as $item)
                            @php
                                $namaBarang = $item->barang->nama_barang ?? 'Barang';
                                $kodeBarang = $item->barang->kode_barang ?? '-';
                                $kondisiBarang = $item->barang->kondisi ?? 'Baik / Normal';

                                $namaPeminjam = $item->user->name ?? 'Mahasiswa';
                                $nimPeminjam = $item->user->nim ?? '-';
                                $emailPeminjam = $item->user->email ?? '-';

                                $mulai = $item->waktu_mulai ? Carbon::parse($item->waktu_mulai) : null;
                                $kembali = $item->batas_pengembalian ? Carbon::parse($item->batas_pengembalian) : null;

                                $waktuRange =
                                    ($mulai ? $mulai->format('d M H:i') : '-') .
                                    ' - ' .
                                    ($kembali ? $kembali->format('d M H:i') : '-');
                                $mulaiFmt = $mulai ? $mulai->format('d M, H:i') : '-';
                                $kembaliFmt = $kembali ? $kembali->format('d M, H:i') : '-';

                                if ($kembali && $now->gt($kembali)) {
                                    $statusMon = 'Terlambat';
                                    $peringatanText =
                                        'Melewati batas pengembalian (' .
                                        $kembali->diffForHumans($now, true) .
                                        ' yang lalu)';
                                } elseif ($mulai && $now->lt($mulai)) {
                                    $statusMon = 'Terjadwal';
                                    $peringatanText = 'Peminjaman terjadwal mulai ' . $mulai->format('d M Y, H:i');
                                } else {
                                    $statusMon = 'Berjalan';
                                    $peringatanText = 'Peminjaman sedang berlangsung normal';
                                }
                            @endphp

                            <tr
                                class="{{ $statusMon === 'Terlambat' ? 'bg-rose-50/30 hover:bg-white rounded-2xl border border-rose-200/80' : 'bg-white/80 hover:bg-white rounded-2xl border border-gray-200/70 hover:border-brand-800/40' }} shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg group">
                                <td
                                    class="py-4 px-4 rounded-l-2xl font-bold text-gray-900 group-hover:text-brand-800 transition-colors">
                                    {{ $namaBarang }}
                                </td>
                                <td class="py-4 px-4 font-semibold text-gray-800">
                                    {{ $namaPeminjam }} - {{ $nimPeminjam }}
                                </td>
                                <td class="py-4 px-4 text-gray-600 font-medium">
                                    {{ $waktuRange }}
                                </td>
                                <td class="py-4 px-4 text-center">
                                    @if ($statusMon === 'Terlambat')
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-50 text-rose-700 border border-rose-200 rounded-full font-bold text-[11px] shadow-xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600 animate-ping"></span>
                                            <span>Terlambat</span>
                                        </span>
                                    @elseif ($statusMon === 'Terjadwal')
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-700 border border-amber-200 rounded-full font-bold text-[11px] shadow-xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            <span>Terjadwal</span>
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-700 border border-blue-200 rounded-full font-bold text-[11px] shadow-xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                                            <span>Berjalan</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center rounded-r-2xl">
                                    <button type="button"
                                        onclick="openModalMonitoring(
        '{{ $item->id }}',
        '{{ addslashes($namaBarang . ' (' . $kodeBarang . ')') }}',
        '{{ addslashes($namaPeminjam) }}',
        '{{ addslashes($nimPeminjam) }}',
        '{{ addslashes($emailPeminjam) }}',
        '{{ $mulaiFmt }}',
        '{{ $kembaliFmt }}',
        '{{ addslashes($item->keperluan ?? '-') }}',
        '{{ addslashes($kondisiBarang) }}',
        '{{ addslashes($peringatanText) }}',
        '{{ $statusMon }}'
    )"
                                        class="btn-3d px-5 py-2.5 bg-gradient-to-r from-brand-800 to-brand-900 hover:from-brand-900 hover:to-black text-white font-black rounded-xl transition-all shadow-md shadow-brand-800/20 cursor-pointer inline-flex items-center gap-1.5">
                                        <span>Detail</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="py-8 text-center text-gray-500 font-medium bg-white rounded-2xl border border-gray-200/80">
                                    Belum ada peminjaman aktif yang sedang dipantau.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        function openModalMonitoring(id, barang, nama, nim, email, mulai, kembali, keperluan, kondisi, peringatan, status) {
            const setText = (elId, val) => {
                const el = document.getElementById(elId);
                if (el) el.innerText = val;
            };

            setText('monBarang', barang);
            setText('monNama', nama);
            setText('monNim', nim);
            setText('monEmail', email);
            setText('monMulai', mulai);
            setText('monKembali', kembali);
            setText('monKeperluan', keperluan);
            setText('monKondisi', kondisi);
            setText('monPeringatanText', peringatan);
            setText('monStatusText', status);

            const formKembali = document.getElementById('formKonfirmasiKembali');
            if (formKembali) {
                formKembali.action = `/admin/monitoring/${id}/kembalikan`;
            }

            const banner = document.getElementById('monBannerPeringatanWrapper');
            if (banner) {
                if (status === 'Terlambat') {
                    banner.className =
                        'bg-gradient-to-r from-rose-50 to-orange-50 border border-rose-200/80 rounded-2xl p-4 shadow-sm flex items-center gap-3.5 text-rose-800';
                } else {
                    banner.className =
                        'bg-gradient-to-r from-blue-50 to-sky-50 border border-blue-200/80 rounded-2xl p-4 shadow-sm flex items-center gap-3.5 text-blue-800';
                }
            }

            const modal = document.getElementById('modalDetailMonitoring');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeModalMonitoring() {
            const modal = document.getElementById('modalDetailMonitoring');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
@endpush
