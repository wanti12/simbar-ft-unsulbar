<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang - SIMBAR FT-UNSULBAR</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-gradient-to-br from-slate-100 via-gray-300 to-slate-200 font-sans text-gray-800 min-h-screen flex flex-col justify-between">

    <!-- Header Berdasarkan Role (Tetap dikomen sesuai permintaan) -->
    {{-- 
    <header class="w-full bg-brand-900 shadow-md py-4 px-6 flex items-center justify-between text-white">
        <div class="flex items-center gap-3">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-10 h-10 object-contain">
            <div>
                <h1 class="font-black text-base">SIMBAR</h1>
                <p class="text-[10px] text-gray-300">Login sebagai: {{ ucfirst(auth()->user()->role) }}</p>
            </div>
        </div>
        
        @if (auth()->user()->role === 'admin' || auth()->user()->role === 'super_admin')
            <a href="{{ url('/admin/dashboard') }}" class="text-xs bg-white/10 px-3 py-1.5 rounded-xl hover:bg-white/20 font-bold">Dashboard Admin</a>
        @else
            <a href="{{ url('/mahasiswa/dashboard') }}" class="text-xs bg-white/10 px-3 py-1.5 rounded-xl hover:bg-white/20 font-bold">Dashboard Saya</a>
        @endif
    </header> 
    --}}

    <!-- Header Sementara untuk preview -->
    <header
        class="w-full bg-brand-900 text-white shadow-md px-6 py-4 flex items-center gap-4 border-b border-brand-950/20">
        <div
            class="bg-white/10 backdrop-blur-md p-2 rounded-2xl border border-white/20 flex items-center justify-center shadow-inner w-14 h-14 shrink-0 overflow-hidden">
            <!-- Ganti path/src di bawah ini dengan direktori file logo kamu nanti (contoh: asset('images/logo.png')) -->
            <img src="{{ asset('img/logo.png') }}" alt="Logo SIMBAR" class="w-full h-full object-contain drop-shadow-md">
        </div>
        <div>
            <h1 class="text-2xl font-black tracking-wider uppercase">SIMBAR</h1>
            <p class="text-xs text-gray-200 font-medium tracking-wide">Sistem Informasi Monitoring Peminjaman Barang -
                Fakultas Teknik Unsulbar</p>
        </div>
    </header>

    <!-- Konten Utama (Layout 2 Kolom / Grid seperti referensi) -->
    <main class="flex-1 flex items-center justify-center p-4 sm:p-6 my-auto">
        <div
            class="bg-white/95 backdrop-blur-xl border border-gray-200/80 rounded-3xl max-w-4xl w-full p-6 sm:p-8 shadow-2xl space-y-6">

            <!-- Judul Bagian Atas Card -->
            <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                {{-- <a href="javascript:history.back()"
                    class="w-10 h-10 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a> --}}
                <h2 class="text-xl font-bold text-gray-900 tracking-tight">Detail Barang</h2>
            </div>

            <!-- Grid 2 Kolom (Kiri: Gambar & QR Code, Kanan: Spesifikasi) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

                <!-- Kolom Kiri (Gambar & Opsional Kotak Tambahan) -->
                <div class="space-y-4">
                    <!-- Box Gambar -->
                    <div class="bg-white border border-gray-200/80 p-5 rounded-3xl shadow-sm space-y-3">
                        <span
                            class="text-xs font-bold text-gray-500 uppercase tracking-wider block text-center">Gambar</span>
                        <div
                            class="w-full h-48 bg-gray-50 rounded-2xl border border-gray-100 overflow-hidden flex items-center justify-center">
                            @if (!empty($barang->gambar))
                                <img src="{{ asset('storage/barang/' . $barang->gambar) }}"
                                    alt="{{ $barang->nama_barang }}" class="w-full h-full object-contain rounded-xl">
                            @else
                                <img src="{{ asset('img/proyektor.png') }}" alt="{{ $barang->nama_barang }}"
                                    class="w-full h-full object-contain rounded-xl">
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan (Detail Spesifikasi) -->
                <div class="bg-white border border-gray-200/80 p-6 rounded-3xl shadow-sm space-y-5">

                    <!-- Status Badge -->
                    <div>
                        @if ($barang->status == 'Tersedia')
                            <span
                                class="inline-flex items-center gap-1.5 px-3.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full font-bold text-xs">
                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                Tersedia
                            </span>
                        @else
                            <span
                                class="inline-flex items-center gap-1.5 px-3.5 py-1 bg-blue-50 text-blue-700 border border-blue-200 rounded-full font-bold text-xs">
                                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                {{ $barang->status }}
                            </span>
                        @endif
                    </div>

                    <!-- Nama Barang & Kode -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 tracking-tight leading-snug">
                            {{ $barang->nama_barang }}
                        </h3>
                        <span class="text-xs font-semibold text-gray-500 block mt-0.5">
                            Kode barang:
                            <strong class="text-gray-900 font-bold">{{ $barang->kode_barang }}</strong>
                        </span>
                    </div>

                    <!-- Detail Spesifikasi -->
                    <div class="space-y-3 text-xs border-t border-gray-100 pt-4">
                        <div class="flex items-start gap-4">
                            <span class="text-gray-400 font-bold uppercase tracking-wider w-28 shrink-0">Kondisi</span>
                            <span class="text-gray-900 font-semibold flex-1">{{ $barang->kondisi }}</span>
                        </div>

                        <div class="flex items-start gap-4">
                            <span class="text-gray-400 font-bold uppercase tracking-wider w-28 shrink-0">Lokasi
                                Asal</span>
                            <span class="text-gray-900 font-semibold flex-1">{{ $barang->lokasi }}</span>
                        </div>

                        <div class="flex items-start gap-4 pt-1">
                            <span
                                class="text-gray-400 font-bold uppercase tracking-wider w-28 shrink-0">Deskripsi</span>
                            <p class="text-gray-600 font-normal flex-1 leading-relaxed">
                                {{ $barang->deskripsi }}
                            </p>
                        </div>
                    </div>

                </div>


            </div> {{-- Penutup grid 2 kolom --}}

            @if ($peminjaman)
                <!-- Informasi Peminjaman -->
                <div class="border-t border-gray-100 pt-5 space-y-4">

                    <div>
                        <h3 class="text-base font-bold text-gray-900">
                            Informasi Peminjaman
                        </h3>
                        <p class="text-xs text-gray-500 mt-1">
                            Informasi pengguna yang sedang meminjam barang ini.
                        </p>
                    </div>

                    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 space-y-4">

                        <!-- Nama Peminjam -->
                        <div class="flex items-start gap-4">
                            <span class="text-gray-500 text-xs font-bold w-32 shrink-0">
                                Nama Peminjam
                            </span>
                            <span class="text-gray-900 text-sm font-bold flex-1">
                                {{ $peminjaman->user->name ?? '-' }}
                            </span>
                        </div>

                        <!-- NIM -->
                        <div class="flex items-start gap-4">
                            <span class="text-gray-500 text-xs font-bold w-32 shrink-0">
                                NIM
                            </span>
                            <span class="text-gray-900 text-sm font-semibold flex-1">
                                {{ $peminjaman->user->nim ?? '-' }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <div class="space-y-1">
                                <p class="text-xs text-gray-500 font-semibold">Tanggal Pinjam</p>
                                <p class="text-sm font-bold text-gray-900">
                                    {{ $peminjaman->waktu_mulai?->format('d F Y') ?? '-' }}
                                </p>
                            </div>

                            <div class="space-y-1">
                                <p class="text-xs text-gray-500 font-semibold">Jam Pinjam</p>
                                <p class="text-sm font-bold text-gray-900">
                                    {{ $peminjaman->waktu_mulai?->format('H:i') ?? '-' }} WITA
                                </p>
                            </div>

                            <div class="space-y-1">
                                <p class="text-xs text-gray-500 font-semibold">Tanggal Pengembalian</p>
                                <p class="text-sm font-bold text-gray-900">
                                    {{ $peminjaman->batas_pengembalian?->format('d F Y') ?? '-' }}
                                </p>
                            </div>

                            <div class="space-y-1">
                                <p class="text-xs text-gray-500 font-semibold">Batas Jam Pengembalian</p>
                                <p class="text-sm font-bold text-gray-900">
                                    {{ $peminjaman->batas_pengembalian?->format('H:i') ?? '-' }} WITA
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
            @endif

            <!-- Tombol Aksi Bawah (Tetap dikomen sesuai permintaan) -->
            {{-- 
            @if (auth()->user()->role === 'mahasiswa')
                <div class="pt-2">
                    <a href="#" class="block w-full py-3 bg-gradient-to-r from-brand-800 to-brand-900 text-white text-center font-black rounded-xl text-xs shadow-md">
                        Ajukan Peminjaman Barang Ini
                    </a>
                </div>
            @endif 
            --}}

        </div>
    </main>

    <footer
        class="w-full text-center py-4 text-[11px] text-gray-500 font-medium bg-white/40 border-t border-gray-200/60">
        &copy; 2026 SIMBAR: Sistem Informasi Monitoring Peminjaman Barang • Fakultas Teknik Unsulbar
    </footer>
</body>

</html>
