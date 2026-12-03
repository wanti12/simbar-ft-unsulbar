<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMBAR - Sistem Informasi Monitoring Peminjaman Barang Fakultas</title>

    <!-- Google Fonts & Lucide Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-gradient-to-br from-slate-100 via-gray-250 to-slate-200 font-sans text-gray-800 min-h-screen flex flex-col justify-between selection:bg-brand-800 selection:text-white">

    <!-- Hero Section 3D -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-grow w-full">

        <div
            class="relative overflow-hidden bg-gradient-to-br from-brand-900 via-brand-800 to-red-950 rounded-3xl p-8 sm:p-12 text-white shadow-2xl shadow-brand-900/40 border border-white/10 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

            <!-- Background Decorative Blur Orbs (3D Glow effect) -->
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-red-500/20 rounded-full blur-3xl pointer-events-none">
            </div>
            <div
                class="absolute -bottom-24 -right-24 w-96 h-96 bg-brand-800/50 rounded-full blur-3xl pointer-events-none">
            </div>

            <!-- Hero Left Content -->
            <div class="lg:col-span-7 space-y-6 relative z-10">
                <span
                    class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md text-white/95 text-xs font-semibold px-4 py-1.5 rounded-full border border-white/25 shadow-inner">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Fakultas Teknik • Universitas Sulawesi Barat
                </span>

                <h2 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-tight">
                    Pinjam barang fakultas, <span
                        class="bg-gradient-to-r from-amber-200 to-white bg-clip-text text-transparent">tanpa
                        tebak-tebakan</span> jadwal.
                </h2>

                <p class="text-white/85 text-base sm:text-lg leading-relaxed max-w-2xl font-light">
                    SIMBAR Menampilkan barang, status ketersediaan, dan jadwal peminjaman secara real-time, lengkap
                    dengan QR Code di setiap barang agar informasinya bisa diakses langsung di tempat.
                </p>

                <!-- Tombol Masuk Diperbaiki dengan z-index dan cursor-pointer agar aman diklik -->
                <div class="pt-2 flex flex-wrap gap-4 items-center relative z-50">
                    <a href="/login" onclick="window.location.href='/login'; return false;"
                        class="inline-flex items-center gap-3 bg-white text-brand-900 hover:bg-gray-100 font-bold px-7 py-3.5 rounded-xl transition-all shadow-2xl hover:shadow-3xl hover:-translate-y-1 text-base cursor-pointer pointer-events-auto relative z-50">
                        Masuk Ke Simbar
                        <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>

            <!-- Hero Right 3D Glass Widget Status -->
            <div class="lg:col-span-5 relative z-10">
                <div class="glass-card-3d p-6 rounded-2xl space-y-4">
                    <div class="flex items-center justify-between pb-2 border-b border-white/10">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-white/80 flex items-center gap-2">
                            <i data-lucide="activity" class="w-4 h-4 text-emerald-400"></i>
                            Live Status Barang
                        </h3>
                        <span class="text-[10px] bg-white/20 px-2 py-0.5 rounded text-white/80">Update Real-time</span>
                    </div>

                    <div class="space-y-3">
                        <div
                            class="bg-black/20 backdrop-blur-sm p-3.5 rounded-xl flex items-center justify-between text-sm hover:bg-black/30 transition-colors border border-white/5">
                            <div class="flex items-center gap-3">
                                <i data-lucide="projector" class="w-4 h-4 text-emerald-400"></i>
                                <span class="font-medium text-white/90">Proyektor Epson EB-X06</span>
                            </div>
                            <span
                                class="bg-emerald-500/20 text-emerald-300 text-xs px-3 py-1 rounded-full font-semibold border border-emerald-500/40">Tersedia</span>
                        </div>

                        <div
                            class="bg-black/20 backdrop-blur-sm p-3.5 rounded-xl flex items-center justify-between text-sm hover:bg-black/30 transition-colors border border-white/5">
                            <div class="flex items-center gap-3">
                                <i data-lucide="projector" class="w-4 h-4 text-amber-400"></i>
                                <span class="font-medium text-white/90">Proyektor BenQ MS550</span>
                            </div>
                            <span
                                class="bg-amber-500/20 text-amber-300 text-xs px-3 py-1 rounded-full font-semibold border border-amber-500/40">Dipinjam
                                s/d 26 Sep</span>
                        </div>

                        <div
                            class="bg-black/20 backdrop-blur-sm p-3.5 rounded-xl flex items-center justify-between text-sm hover:bg-black/30 transition-colors border border-white/5">
                            <div class="flex items-center gap-3">
                                <i data-lucide="speaker" class="w-4 h-4 text-blue-400"></i>
                                <span class="font-medium text-white/90">Speaker Portable JBL</span>
                            </div>
                            <span
                                class="bg-blue-500/20 text-blue-300 text-xs px-3 py-1 rounded-full font-semibold border border-blue-500/40">Terjadwal
                                27 Sep</span>
                        </div>

                        <div
                            class="bg-black/20 backdrop-blur-sm p-3.5 rounded-xl flex items-center justify-between text-sm hover:bg-black/30 transition-colors border border-white/5">
                            <div class="flex items-center gap-3">
                                <i data-lucide="camera" class="w-4 h-4 text-rose-400"></i>
                                <span class="font-medium text-white/90">Kamera DSLR Canon 1500D</span>
                            </div>
                            <span
                                class="bg-rose-500/20 text-rose-300 text-xs px-3 py-1 rounded-full font-semibold border border-rose-500/40">Terlambat
                                2 hari</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- 3 Feature Cards (Elevated 3D Effect) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">

            <!-- Card 1 -->
            <div
                class="card-3d bg-white p-8 rounded-2xl space-y-4 border border-gray-200/90 shadow-[0_15px_35px_rgba(0,0,0,0.08)] hover:border-brand-800 transition-all duration-300">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-red-100 to-red-50 text-brand-800 rounded-2xl flex items-center justify-center font-bold shadow-inner">
                    <i data-lucide="calendar-check" class="w-7 h-7"></i>
                </div>
                <h3 class="font-bold text-gray-900 text-xl">Bebas Bentrok Waktu</h3>
                <p class="text-sm text-gray-600 leading-relaxed font-normal">
                    Sistem memeriksa jadwal secara otomatis dan menolak pengajuan yang bertabrakan dengan Peminjam lain.
                </p>
            </div>

            <!-- Card 2 -->
            <div
                class="card-3d bg-white p-8 rounded-2xl space-y-4 border border-gray-200/90 shadow-[0_15px_35px_rgba(0,0,0,0.08)] hover:border-brand-800 transition-all duration-300">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-red-100 to-red-50 text-brand-800 rounded-2xl flex items-center justify-center font-bold shadow-inner">
                    <i data-lucide="qr-code" class="w-7 h-7"></i>
                </div>
                <h3 class="font-bold text-gray-900 text-xl">Info Barang Instan</h3>
                <p class="text-sm text-gray-600 leading-relaxed font-normal">
                    Pindai QR Code di bodi fisik barang untuk langsung melihat status ketersediaan dan detail riwayat
                    peminjaman.
                </p>
            </div>

            <!-- Card 3 -->
            <div
                class="card-3d bg-white p-8 rounded-2xl space-y-4 border border-gray-200/90 shadow-[0_15px_35px_rgba(0,0,0,0.08)] hover:border-brand-800 transition-all duration-300">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-red-100 to-red-50 text-brand-800 rounded-2xl flex items-center justify-center font-bold shadow-inner">
                    <i data-lucide="bell-ring" class="w-7 h-7"></i>
                </div>
                <h3 class="font-bold text-gray-900 text-xl">Keterlambatan Otomatis Terdeteksi</h3>
                <p class="text-sm text-gray-600 leading-relaxed font-normal">
                    Notifikasi otomatis terkirim ke staf fakultas jika barang melewati batas pengembalian tanpa perlu
                    perekaman manual.
                </p>
            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200/80 py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 text-center text-xs text-gray-500 font-medium">
            &copy; 2026 SIMBAR • Fakultas Teknik Universitas Sulawesi Barat.
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>
