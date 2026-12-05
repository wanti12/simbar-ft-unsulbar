@extends('admin.master')

@section('title', 'Kelola Data Barang - SIMBAR FT-UNSULBAR')

@section('content')
    <div class="space-y-6">

        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Kelola data barang</h2>
            </div>

            <!-- Tombol Tambah Barang Memanggil Modal -->
            <button type="button" onclick="openModalTambah()"
                class="btn-3d inline-flex items-center justify-center gap-2 bg-gradient-to-r from-brand-800 to-brand-900 hover:from-brand-900 hover:to-black text-white font-bold px-5 py-2.5 rounded-xl text-xs shadow-lg shadow-brand-800/25 transition-all cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Barang</span>
            </button>
        </div>

        <!-- Notifikasi Sukses jika ada -->
        @if (session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded-xl text-xs font-bold">
                {{ session('success') }}
            </div>
        @endif

        <!-- Card Container Utama Tabel (3D Glassmorphic) -->
        <div class="bg-white/95 backdrop-blur-xl border border-gray-200/80 rounded-3xl p-6 shadow-xl space-y-4">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-separate border-spacing-y-3">
                    <thead>
                        <tr class="text-gray-500 font-bold uppercase tracking-wider text-[11px] border-b border-gray-200">
                            <th class="py-3 px-4">Kode</th>
                            <th class="py-3 px-4">Nama Barang</th>
                            <th class="py-3 px-4">Lokasi</th>
                            <th class="py-3 px-4">Kondisi</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">QR</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="font-medium text-gray-700">

                        @forelse($barangs as $barang)
                            <tr
                                class="bg-white rounded-2xl border border-gray-200/80 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:scale-[1.005] hover:shadow-lg hover:shadow-brand-800/10 hover:border-brand-800/30 group">
                                <td
                                    class="py-4 px-4 rounded-l-2xl font-bold text-gray-900 group-hover:text-brand-800 transition-colors">
                                    {{ $barang->kode_barang }}
                                </td>
                                <td class="py-4 px-4 font-semibold text-gray-800">{{ $barang->nama_barang }}</td>
                                <td class="py-4 px-4 text-gray-600 font-medium">{{ $barang->lokasi }}</td>
                                <td class="py-4 px-4 text-gray-600">{{ $barang->kondisi }}</td>
                                <td class="py-4 px-4">
                                    @if ($barang->status == 'Tersedia')
                                        <span
                                            class="inline-flex items-center gap-1.5 bg-emerald-100/80 text-emerald-800 border border-emerald-300/60 px-3 py-1 rounded-full text-[11px] font-bold shadow-xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            Tersedia
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 bg-blue-100/80 text-blue-800 border border-blue-300/60 px-3 py-1 rounded-full text-[11px] font-bold shadow-xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                            Dipinjam
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    <button type="button"
                                        onclick="openModalQr('{{ $barang->kode_barang }}', '{{ $barang->nama_barang }}')"
                                        class="text-brand-800 font-bold hover:underline cursor-pointer">Lihat</button>
                                </td>
                                <td class="py-4 px-4 text-center rounded-r-2xl">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <!-- Tombol Ubah -->
                                        <button type="button"
                                            onclick="openModalEdit('{{ $barang->id }}', '{{ $barang->kode_barang }}', '{{ $barang->nama_barang }}', '{{ $barang->lokasi }}', '{{ $barang->deskripsi }}', '{{ $barang->kondisi }}', '{{ $barang->status }}')"
                                            class="btn-3d px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold rounded-xl transition-all shadow-xs cursor-pointer">Ubah</button>

                                        <!-- Form Hapus Aman (POST + DELETE) -->
                                        <form action="{{ route('admin.barang.destroy', $barang->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn-3d px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl transition-all shadow-xs cursor-pointer">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-6 text-gray-500 font-medium">Belum ada data barang
                                    di database.</td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>

    </div>

    <!-- Include Modal Tambah, Edit, dan QR -->
    @include('admin.barang.tambah')
    @include('admin.barang.edit')
    @include('admin.barang.qr')

@endsection

@push('scripts')
    <script>
        // Fungsi Kontrol Modal Tambah
        function openModalTambah() {
            const modal = document.getElementById('modalTambahBarang');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeModalTambah() {
            const modal = document.getElementById('modalTambahBarang');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }

        // Fungsi Kontrol Modal Edit (Menarik data ke form edit & mengubah URL action)
        function openModalEdit(id, kode, nama, lokasi, deskripsi, kondisi, status) {
            document.getElementById('editKode').value = kode;
            document.getElementById('editNama').value = nama;
            document.getElementById('editLokasi').value = lokasi;
            document.getElementById('editDeskripsi').value = deskripsi;
            document.getElementById('editKondisi').value = kondisi;
            document.getElementById('editStatus').value = status;

            // Generate QR otomatis sesuai kode barang yang dibuka
            const qrImg = document.getElementById('editQrImage');
            if (qrImg) {
                const qrText = window.location.origin + "/scan/barang/" + kode;
                qrImg.src = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent(qrText)}`;
            }

            // Arahkan action form ke rute update berdasarkan ID barang
            const formEdit = document.getElementById('formEditBarang');
            if (formEdit) {
                formEdit.action = `/admin/barang/${id}`;
            }

            const modal = document.getElementById('modalEditBarang');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeModalEdit() {
            const modal = document.getElementById('modalEditBarang');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }

        // Fungsi Kontrol Modal QR
        function openModalQr(kode, nama) {
            const elQrNama = document.getElementById('qrNamaBarang');
            const elQrKode = document.getElementById('qrKodeBarang');
            const elQrImage = document.getElementById('qrImageElement');
            const elDownloadBtn = document.getElementById('downloadQrBtn');

            if (elQrNama) elQrNama.innerText = nama;
            if (elQrKode) elQrKode.innerText = kode;

            const qrText = window.location.origin + "/scan/barang/" + kode;
            const qrApiUrl = `https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=${encodeURIComponent(qrText)}`;

            if (elQrImage) elQrImage.src = qrApiUrl;
            if (elDownloadBtn) elDownloadBtn.href = qrApiUrl;

            const modal = document.getElementById('modalQrBarang');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeModalQr() {
            const modal = document.getElementById('modalQrBarang');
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


        function sinkronStatusKondisi(kondisiId, statusId) {
            const kondisiEl = document.getElementById(kondisiId);
            const statusEl = document.getElementById(statusId);
            if (!kondisiEl || !statusEl) return;

            if (kondisiEl.value === 'Perbaikan') {
                statusEl.value = 'Dipinjam';
            } else if (statusEl.value === 'Dipinjam') {
                statusEl.value = 'Tersedia';
            }
        }
    </script>
@endpush
