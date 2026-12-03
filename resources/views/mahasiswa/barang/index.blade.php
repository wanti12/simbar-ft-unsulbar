@extends('mahasiswa.master')

@section('title', 'Daftar Barang - SIMBAR FT-UNSUB')

@section('content')
    <div class="space-y-6 w-full pb-10">
        <!-- Judul Halaman di Atas -->
        <div>
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">Daftar Barang</h2>
        </div>

        <!-- Notifikasi Berhasil / Gagal / Validasi Pengajuan -->
        @if (session('success'))
            <div
                class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-xl text-xs font-bold flex items-center gap-2 shadow-xs">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="bg-rose-100 border border-rose-400 text-rose-800 px-4 py-3 rounded-xl text-xs font-bold flex items-center gap-2 shadow-xs">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div
                class="bg-rose-100 border border-rose-400 text-rose-800 px-4 py-3 rounded-xl text-xs font-bold space-y-1 shadow-xs">
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0"></i>
                    <span>Pengajuan gagal dikirim, periksa kembali isian form:</span>
                </div>
                <ul class="list-disc list-inside font-semibold text-[11px] pl-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Grid Katalog Barang Dinamis dari Database -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

            @forelse($barangs as $barang)
                @php
                    $imgUrl = !empty($barang->gambar)
                        ? asset('storage/barang/' . $barang->gambar)
                        : asset('img/proyektor.png');
                @endphp

                <div
                    class="bg-white border border-gray-200/80 rounded-3xl overflow-hidden flex flex-col justify-between shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:scale-[1.01] hover:shadow-xl hover:shadow-brand-800/10 hover:border-brand-800/30 group {{ $barang->status !== 'Tersedia' ? 'opacity-90' : '' }}">
                    <div class="p-4 space-y-3">
                        <div
                            class="relative w-full h-40 bg-gradient-to-br from-slate-50 to-gray-100 rounded-2xl border border-gray-200/60 flex items-center justify-center overflow-hidden shadow-inner group-hover:border-brand-800/20 transition-colors">
                            <img src="{{ $imgUrl }}" alt="{{ $barang->nama_barang }}"
                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                        </div>

                        <div class="px-1 space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-bold text-brand-800 uppercase tracking-wider">
                                    {{ $barang->kode_barang }}
                                </span>
                                @if ($barang->status === 'Tersedia')
                                    <span
                                        class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full text-[10px] font-bold">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 bg-blue-100 text-blue-800 rounded-full text-[10px] font-bold">
                                        {{ $barang->status }}
                                    </span>
                                @endif
                            </div>

                            <h4 class="font-bold text-gray-900 text-sm group-hover:text-brand-800 transition-colors">
                                {{ $barang->nama_barang }}
                            </h4>
                            <p class="text-xs text-gray-500">
                                {{ $barang->lokasi }} - Kondisi {{ strtolower($barang->kondisi) }}
                            </p>
                        </div>
                    </div>

                    <div class="p-4 bg-gray-50/50 border-t border-gray-100 flex items-center gap-2">
                        <button type="button"
                            onclick="openDetail(
                                '{{ addslashes($barang->nama_barang) }}',
                                '{{ addslashes($barang->kode_barang) }}',
                                '{{ addslashes($barang->kondisi) }}',
                                '{{ addslashes($barang->lokasi) }}',
                                '{{ addslashes($barang->deskripsi) }}',
                                '{{ addslashes($barang->status) }}',
                                '{{ $imgUrl }}'
                            )"
                            class="w-1/2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2 rounded-xl text-xs flex items-center justify-center gap-1.5 transition-colors cursor-pointer">
                            <i data-lucide="info" class="w-3.5 h-3.5"></i>
                            Detail
                        </button>

                        @if ($barang->status === 'Tersedia')
                            <button type="button"
                                onclick="openPinjam('{{ addslashes($barang->nama_barang) }}', '{{ $barang->id }}')"
                                class="btn-3d w-1/2 bg-gradient-to-r from-brand-800 to-brand-900 hover:from-brand-900 hover:to-black text-white font-bold py-2 rounded-xl text-xs flex items-center justify-center gap-1.5 shadow-md shadow-brand-800/20 cursor-pointer">
                                <i data-lucide="calendar-plus" class="w-3.5 h-3.5"></i>
                                Pinjam
                            </button>
                        @else
                            <button type="button" disabled
                                class="w-1/2 bg-gray-200 text-gray-400 font-bold py-2 rounded-xl text-xs flex items-center justify-center gap-1 text-center cursor-not-allowed">
                                <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                                {{ $barang->status }}
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div
                    class="col-span-full bg-white border border-gray-200/80 rounded-3xl p-8 text-center text-xs text-gray-500 font-medium">
                    Belum ada data barang yang tersedia di katalog.
                </div>
            @endforelse

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openDetail(nama, kode, kondisi, lokasi, deskripsi, status, imgUrl) {
            const elNama = document.getElementById('detailNamaBarang');
            const elKode = document.getElementById('detailKodeBarang');
            const elKondisi = document.getElementById('detailKondisi');
            const elLokasi = document.getElementById('detailLokasi');
            const elDeskripsi = document.getElementById('detailDeskripsi');
            const elStok = document.getElementById('detailStok');
            const imgElem = document.getElementById('detailImage');
            const btnPinjam = document.getElementById('btnPinjamDariDetail');

            if (elNama) elNama.innerText = nama;
            if (elKode) elKode.innerText = kode;
            if (elKondisi) elKondisi.innerText = kondisi;
            if (elLokasi) elLokasi.innerText = lokasi;
            if (elDeskripsi) elDeskripsi.innerText = deskripsi;

            if (elStok) {
                elStok.innerText = status;
                if (status.toLowerCase() !== 'tersedia') {
                    elStok.className =
                        "inline-flex items-center gap-1.5 bg-rose-50 text-rose-700 border border-rose-200 px-3 py-1 rounded-full text-xs font-bold shadow-xs";
                } else {
                    elStok.className =
                        "inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 rounded-full text-xs font-bold shadow-xs";
                }
            }

            if (imgElem) {
                imgElem.src = imgUrl;
                imgElem.alt = nama;
            }

            // --- DITARUH DI SINI (UPDATE QR CODE DI POP-UP DETAIL) ---
            const qrElem = document.getElementById('detailQrImage');
            if (qrElem && kode) {
                const qrText = window.location.origin + "/scan/barang/" + kode;
                qrElem.src = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent(qrText)}`;
            }
            // ----------------------------------------------------------

            if (btnPinjam) {
                if (status.toLowerCase() !== 'tersedia') {
                    btnPinjam.classList.add('hidden');
                    btnPinjam.style.display = 'none';
                } else {
                    btnPinjam.classList.remove('hidden');
                    btnPinjam.style.display = 'flex';
                }
            }

            const container = document.getElementById('popupDetailBarang');
            if (container) {
                container.classList.remove('hidden');
                container.classList.add('flex');
            }
        }

        function closeDetail() {
            const container = document.getElementById('popupDetailBarang');
            if (container) {
                container.classList.remove('flex');
                container.classList.add('hidden');
            }
        }

        function openPinjam(namaBarang, kodeBarang) {
            const selectBarang = document.getElementById('selectBarangPinjam');
            if (selectBarang) {
                for (let i = 0; i < selectBarang.options.length; i++) {
                    if (selectBarang.options[i].value === kodeBarang) {
                        selectBarang.selectedIndex = i;
                        break;
                    }
                }
            }

            const now = new Date();
            const nowString = now.toISOString().slice(0, 16);
            const inputMulai = document.getElementById('waktuMulai');
            const inputKembali = document.getElementById('waktuKembali');

            if (inputMulai) inputMulai.min = nowString;
            if (inputKembali) inputKembali.min = nowString;

            const errorAlert = document.getElementById('errorDateAlert');
            if (errorAlert) {
                errorAlert.classList.add('hidden');
                errorAlert.classList.remove('flex');
            }

            const container = document.getElementById('popupFormPinjam');
            if (container) {
                container.classList.remove('hidden');
                container.classList.add('flex');
            }
        }

        function closePinjam() {
            const container = document.getElementById('popupFormPinjam');
            if (container) {
                container.classList.remove('flex');
                container.classList.add('hidden');
            }
        }

        function handleWaktuMulaiChange() {
            const inputMulai = document.getElementById('waktuMulai');
            const inputKembali = document.getElementById('waktuKembali');
            const errorAlert = document.getElementById('errorDateAlert');

            if (inputMulai && inputMulai.value) {
                inputKembali.min = inputMulai.value;

                if (inputKembali.value && inputKembali.value <= inputMulai.value) {
                    inputKembali.value = '';
                    errorAlert.classList.remove('hidden');
                    errorAlert.classList.add('flex');
                } else if (errorAlert) {
                    errorAlert.classList.add('hidden');
                    errorAlert.classList.remove('flex');
                }
            }
        }

        function handleWaktuKembaliChange() {
            const inputMulai = document.getElementById('waktuMulai');
            const inputKembali = document.getElementById('waktuKembali');
            const errorAlert = document.getElementById('errorDateAlert');

            if (inputMulai && inputKembali && inputMulai.value && inputKembali.value) {
                if (inputKembali.value <= inputMulai.value) {
                    inputKembali.value = '';
                    errorAlert.classList.remove('hidden');
                    errorAlert.classList.add('flex');
                } else if (errorAlert) {
                    errorAlert.classList.add('hidden');
                    errorAlert.classList.remove('flex');
                }
            }
        }

        function validateFormPinjam(event) {
            const inputMulai = document.getElementById('waktuMulai');
            const inputKembali = document.getElementById('waktuKembali');

            if (inputKembali && inputMulai && inputKembali.value <= inputMulai.value) {
                event.preventDefault();
                alert('Waktu batas pengembalian harus setelah waktu mulai!');
                return false;
            }
            return true;
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
@endpush
