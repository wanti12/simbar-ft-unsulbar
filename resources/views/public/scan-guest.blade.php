<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang - SIMBAR FT-UNSULBAR</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            800: '#5c0a14',
                            900: '#45060e',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body
    class="bg-neutral-200 font-sans text-gray-800 min-h-screen flex flex-col justify-between antialiased overflow-x-hidden">

    <!-- Header Maroon -->
    <header class="w-full bg-brand-900 shadow-md py-3.5 px-4 flex items-center gap-3">
        <div
            class="bg-white p-1.5 rounded-xl shadow flex items-center justify-center w-11 h-11 shrink-0 overflow-hidden">
            <img src="{{ asset('img/logo.png') }}" alt="Logo SIMBAR" class="w-full h-full object-contain">
        </div>
        <div class="min-w-0">
            <h1 class="text-white font-black text-base leading-tight tracking-wide">SIMBAR</h1>
            <p class="text-[10px] sm:text-[11px] text-gray-200/90 font-medium leading-snug">
                Sistem Informasi Monitoring Peminjaman Barang - Fakultas Teknik Unsulbar
            </p>
        </div>
    </header>

    <!-- Konten Utama (Pas di Layar HP) -->
    <main class="flex-1 w-full flex justify-center items-start px-4 py-5 sm:py-8">
        <div class="bg-white border border-gray-200/90 rounded-3xl w-full max-w-md p-5 sm:p-7 shadow-xl space-y-5">

            <!-- Judul Gambar -->
            <div class="text-center">
                <h2 class="text-xl sm:text-2xl font-serif font-bold text-gray-900 tracking-tight">Gambar</h2>
            </div>

            <!-- Foto Barang -->
            <div class="w-full flex items-center justify-center">
                @if (!empty($barang->gambar))
                    <img src="{{ asset('storage/barang/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}"
                        class="w-full max-w-[260px] h-48 sm:h-52 object-contain bg-white p-2 rounded-2xl border border-gray-200 shadow-sm">
                @else
                    <img src="{{ asset('img/proyektor.png') }}" alt="{{ $barang->nama_barang }}"
                        class="w-full max-w-[260px] h-48 sm:h-52 object-contain bg-white p-2 rounded-2xl border border-gray-200 shadow-sm">
                @endif
            </div>

            <!-- Garis Pemisah Tipis -->
            <hr class="border-t border-gray-200">



            <!-- Informasi Spesifikasi -->
            <div class="space-y-3.5">

                <!-- Status Badge -->
                <div>
                    @if ($barang->status == 'Tersedia')
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-100 text-emerald-800 border border-emerald-200 rounded-full font-bold text-xs">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>Tersedia</span>
                        </span>
                    @else
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-100 text-blue-800 border border-blue-200 rounded-full font-bold text-xs">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                            <span>{{ $barang->status }}</span>
                        </span>
                    @endif
                </div>

                <!-- Nama Barang & Kode -->
                <div>
                    <h3 class="text-lg sm:text-xl font-serif font-bold text-gray-900 leading-snug">
                        {{ $barang->nama_barang }}
                    </h3>
                    <p class="text-xs text-gray-600 mt-0.5">
                        Kode barang: <strong class="text-gray-900 font-bold">{{ $barang->kode_barang }}</strong>
                    </p>
                </div>

                <!-- List Detail Data -->
                <div class="space-y-2.5 text-xs pt-1">
                    <div class="flex items-start gap-3">
                        <span class="text-gray-500 font-medium w-24 shrink-0">Kondisi</span>
                        <span class="text-gray-900 font-semibold flex-1">{{ $barang->kondisi }}</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-gray-500 font-medium w-24 shrink-0">Lokasi asal</span>
                        <span class="text-gray-900 font-semibold flex-1">{{ $barang->lokasi }}</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-gray-500 font-medium w-24 shrink-0">Deskripsi</span>
                        <p class="text-gray-800 font-medium flex-1 leading-relaxed">
                            {{ $barang->deskripsi }}
                        </p>
                    </div>
                </div>

            </div>

            @if ($peminjaman)
                <!-- Informasi Peminjaman -->
                <div class="space-y-3">
                    <h3 class="text-base font-bold text-gray-900">
                        Informasi Peminjaman
                    </h3>

                    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 space-y-3">

                        <!-- Nama Peminjam -->
                        <div class="flex items-start gap-3">
                            <span class="text-gray-500 text-xs font-medium w-28 shrink-0">
                                Nama peminjam
                            </span>
                            <span class="text-gray-900 text-xs font-bold flex-1">
                                {{ $peminjaman->user->name ?? '-' }}
                            </span>
                        </div>

                        <!-- NIM Peminjam -->
                        <div class="flex items-start gap-3">
                            <span class="text-gray-500 text-xs font-medium w-28 shrink-0">
                                NIM
                            </span>
                            <span class="text-gray-900 text-xs font-semibold flex-1">
                                {{ $peminjaman->user->nim ?? '-' }}
                            </span>
                        </div>

                        <!-- Tanggal Pinjam -->
                        <div class="flex items-start gap-3">
                            <span class="text-gray-500 text-xs font-medium w-28 shrink-0">
                                Tanggal pinjam
                            </span>
                            <span class="text-gray-900 text-xs font-semibold flex-1">
                                {{ $peminjaman->waktu_mulai?->format('d F Y') ?? '-' }}
                            </span>
                        </div>

                        <!-- Jam Pinjam -->
                        <div class="flex items-start gap-3">
                            <span class="text-gray-500 text-xs font-medium w-28 shrink-0">
                                Jam pinjam
                            </span>
                            <span class="text-gray-900 text-xs font-semibold flex-1">
                                {{ $peminjaman->waktu_mulai?->format('H:i') ?? '-' }} WITA
                            </span>
                        </div>

                        <hr class="border-amber-200">

                        <!-- Tanggal Pengembalian -->
                        <div class="flex items-start gap-3">
                            <span class="text-gray-500 text-xs font-medium w-28 shrink-0">
                                Tanggal kembali
                            </span>
                            <span class="text-gray-900 text-xs font-semibold flex-1">
                                {{ $peminjaman->batas_pengembalian?->format('d F Y') ?? '-' }}
                            </span>
                        </div>

                        <!-- Jam Pengembalian -->
                        <div class="flex items-start gap-3">
                            <span class="text-gray-500 text-xs font-medium w-28 shrink-0">
                                Batas jam kembali
                            </span>
                            <span class="text-gray-900 text-xs font-bold flex-1">
                                {{ $peminjaman->batas_pengembalian?->format('H:i') ?? '-' }} WITA
                            </span>
                        </div>

                    </div>
                </div>
            @endif

        </div>
    </main>

    <!-- Footer -->
    <footer
        class="w-full text-center py-3.5 px-4 text-[11px] text-gray-500 font-medium bg-white/70 border-t border-gray-200">
        &copy; 2026 SIMBAR: Sistem Informasi Monitoring Peminjaman Barang • Fakultas Teknik Universitas Sulawesi Barat
    </footer>

</body>

</html>
