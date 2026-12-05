@extends('admin.master')

@section('title', 'Pengajuan Peminjaman - SIMBAR FT-UNSULBAR')

@section('content')
    <div class="space-y-6">

        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Pengajuan Peminjaman Masuk</h2>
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

        <!-- Tabel Daftar Pengajuan -->
        <div class="bg-white/95 backdrop-blur-xl border border-gray-200/80 rounded-3xl p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <h3 class="text-base font-black text-gray-900 tracking-tight">Daftar Permintaan Menunggu Validasi</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-separate border-spacing-y-3">
                    <thead>
                        <tr class="text-gray-500 font-bold uppercase tracking-wider text-[11px]">
                            <th class="py-2.5 px-4">Peminjam</th>
                            <th class="py-2.5 px-4">Barang</th>
                            <th class="py-2.5 px-4">Waktu & Jadwal</th>
                            <th class="py-2.5 px-4">Keperluan</th>
                            <th class="py-2.5 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="font-medium text-gray-700">

                        @forelse($pengajuans as $pengajuan)
                            @php
                                $namaPeminjam = $pengajuan->user->name ?? 'Mahasiswa';
                                $nimPeminjam = $pengajuan->user->nim ?? '-';
                                $emailPeminjam = $pengajuan->user->email ?? '-';
                                $namaBarang = $pengajuan->barang->nama_barang ?? 'Barang';
                                $kodeBarang = $pengajuan->barang->kode_barang ?? '-';

                                $mulaiFmt = optional($pengajuan->waktu_mulai)->format('d M, H:i');
                                $selesaiFmt = optional($pengajuan->batas_pengembalian)->format('d M, H:i');

                                $adaPinjamanAktif = \App\Models\Peminjaman::where('barang_id', $pengajuan->barang_id)
                                    ->where('id', '!=', $pengajuan->id)
                                    ->whereIn('status', ['Disetujui', 'Dipinjam'])
                                    ->whereNull('waktu_pengembalian')
                                    ->when($pengajuan->waktu_mulai && $pengajuan->batas_pengembalian, function (
                                        $query,
                                    ) use ($pengajuan) {
                                        $query
                                            ->where('waktu_mulai', '<', $pengajuan->batas_pengembalian)
                                            ->where('batas_pengembalian', '>', $pengajuan->waktu_mulai);
                                    })
                                    ->exists();

                                $statusBentrok = $adaPinjamanAktif
                                    ? 'Barang Sudah Memiliki Peminjaman Disetujui'
                                    : 'Aman / Jadwal Tersedia';
                            @endphp

                            <tr
                                class="bg-white/80 hover:bg-white rounded-2xl border border-gray-200/70 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-brand-800/40 group">
                                <td class="py-4 px-4 rounded-l-2xl">
                                    <div class="font-black text-gray-900 group-hover:text-brand-800 transition-colors">
                                        {{ $namaPeminjam }}
                                    </div>
                                    <span class="text-[10px] text-gray-400 font-bold">NIM: {{ $nimPeminjam }}</span>
                                </td>
                                <td class="py-4 px-4 font-bold text-gray-800">
                                    <div>{{ $namaBarang }}</div>
                                    <span class="text-[10px] text-gray-400 font-bold">{{ $kodeBarang }}</span>
                                </td>
                                <td class="py-4 px-4 text-gray-600 font-medium">
                                    {{ $mulaiFmt }} - {{ $selesaiFmt }}
                                </td>
                                <td class="py-4 px-4 text-gray-600 italic">
                                    "{{ $pengajuan->keperluan }}"
                                </td>
                                <td class="py-4 px-4 text-center rounded-r-2xl">
                                    <button type="button"
                                        onclick="openModalDetail(
                                            '{{ $pengajuan->id }}',
                                            '{{ addslashes($namaPeminjam) }}',
                                            '{{ addslashes($nimPeminjam) }}',
                                            '{{ addslashes($emailPeminjam) }}',
                                            '{{ addslashes($namaBarang . ' (' . $kodeBarang . ')') }}',
                                            '{{ addslashes($statusBentrok) }}',
                                            '{{ $mulaiFmt }}',
                                            '{{ $selesaiFmt }}',
                                            '{{ addslashes($pengajuan->keperluan) }}'
                                        )"
                                        class="btn-3d px-5 py-2.5 bg-gradient-to-r from-brand-800 to-brand-900 hover:from-brand-900 hover:to-black text-white font-black rounded-xl transition-all shadow-md shadow-brand-800/20 cursor-pointer inline-flex items-center gap-1.5">
                                        <span>Detail</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 text-gray-500 font-medium">
                                    Belum ada pengajuan peminjaman yang menunggu validasi.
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
        function toggleAlasanTolak(show) {
            const box = document.getElementById('boxAlasanTolak');
            const input = document.getElementById('alasanPenolakanInput');
            if (!box) return;

            if (show) {
                box.classList.remove('hidden');
                if (input) input.focus();
            } else {
                box.classList.add('hidden');
                if (input) input.value = '';
            }
        }

        function openModalDetail(id, nama, nim, email, barang, statusBentrok, mulai, selesai, keperluan) {
            const setText = (elId, val) => {
                const el = document.getElementById(elId);
                if (el) el.innerText = val;
            };

            setText('detNama', nama);
            setText('detNim', nim);
            setText('detEmail', email);
            setText('detBarang', barang);
            setText('detStatusBentrok', statusBentrok);
            setText('detMulai', mulai);
            setText('detSelesai', selesai);
            setText('detKeperluan', keperluan);

            // Jika di dalam #modalDetailPengajuan ada form setujui & tolak dengan id/action dinamis
            const formSetujui = document.getElementById('formSetujuiPengajuan');
            if (formSetujui) {
                formSetujui.action = `/admin/pengajuan/${id}/setujui`;
            }

            const formTolak = document.getElementById('formTolakPengajuan');
            if (formTolak) {
                formTolak.action = `/admin/pengajuan/${id}/tolak`;
            }

            const modal = document.getElementById('modalDetailPengajuan');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeModalDetail() {
            const modal = document.getElementById('modalDetailPengajuan');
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
