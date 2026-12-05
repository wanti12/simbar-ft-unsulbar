<!-- HEADER UTAMA SIMBAR FT-UNSULBAR -->
<header class="w-full bg-brand-900 text-white shadow-md px-4 md:px-6 py-3 md:py-4 flex items-center gap-3 md:gap-4 border-b border-brand-950/20">

    <!-- TOMBOL MENU HP (HAMBURGER) -->
    <button type="button" onclick="toggleSidebar()"
        class="md:hidden p-2 rounded-xl hover:bg-white/10 transition shrink-0"
        aria-label="Buka Menu">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <!-- LOGO -->
    <div
        class="bg-white/10 backdrop-blur-md p-2 rounded-2xl border border-white/20 flex items-center justify-center shadow-inner w-11 h-11 md:w-14 md:h-14 shrink-0 overflow-hidden">
        <img src="{{ asset('img/logo.png') }}" alt="Logo SIMBAR"
            class="w-full h-full object-contain drop-shadow-md">
    </div>

    <!-- IDENTITAS SIMBAR -->
    <div class="min-w-0">
        <h1 class="text-lg md:text-2xl font-black tracking-wider uppercase">SIMBAR</h1>
        <p class="text-[11px] md:text-xs text-gray-200 font-medium tracking-wide truncate md:whitespace-normal">
            Sistem Informasi Monitoring Peminjaman Barang - Fakultas Teknik Unsulbar
        </p>
    </div>

    <!-- IKON NOTIFIKASI (TAMPIL UNTUK ADMIN & MAHASISWA) -->
    @auth
        @if(in_array(Auth::user()->role, ['admin', 'mahasiswa']))
            @php
                if (isset($jumlahNotifikasi)) {
                    $badgeCount = (int) $jumlahNotifikasi;
                } elseif (Auth::user()->role === 'mahasiswa') {
                    $now = now();
                    $userId = Auth::id();

                    $terlambatCount = \App\Models\Peminjaman::where('user_id', $userId)
                        ->where('status', 'Disetujui')
                        ->whereNull('waktu_pengembalian')
                        ->whereNotNull('batas_pengembalian')
                        ->where('batas_pengembalian', '<', $now)
                        ->count();

                    $belumDibacaCount = \App\Models\Peminjaman::where('user_id', $userId)
                        ->whereNull('notif_dibaca_at')
                        ->where(function ($q) use ($now) {
                            $q->where('status', 'Ditolak')
                                ->orWhere(function ($q2) use ($now) {
                                    $q2->where('status', 'Disetujui')
                                        ->whereNull('waktu_pengembalian')
                                        ->where(function ($q3) use ($now) {
                                            $q3->whereNull('batas_pengembalian')
                                                ->orWhere('batas_pengembalian', '>=', $now);
                                        });
                                });
                        })
                        ->count();

                    $badgeCount = $terlambatCount + $belumDibacaCount;
                } else {
                    $badgeCount = \App\Models\Peminjaman::where('status', 'Disetujui')
                        ->whereNull('waktu_pengembalian')
                        ->whereNotNull('batas_pengembalian')
                        ->where('batas_pengembalian', '<', now())
                        ->count();
                }
            @endphp

            <div class="ml-auto flex items-center shrink-0">
                <a href="{{ Auth::user()->role === 'admin' ? route('admin.notif') : url('/mahasiswa/notifikasi') }}"
                    style="background-color: #ffffff; color: #4a0d16; opacity: 1;"
                    class="relative p-2.5 rounded-2xl shadow-md hover:opacity-95 transition duration-200"
                    title="Notifikasi"
                    aria-label="Notifikasi">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 md:w-7 md:h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-5-5.9V4a1 1 0 0 0-2 0v1.1A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 0 1-6 0m6 0H9" />
                    </svg>
                    @if($badgeCount > 0)
                        <span
                            style="background-color: #e11d48; color: #ffffff; opacity: 1;"
                            class="absolute -top-1.5 -right-1.5 flex items-center justify-center min-w-[20px] h-[20px] px-1 text-[11px] font-black leading-none rounded-full border-2 border-white shadow-sm">
                            {{ $badgeCount }}
                        </span>
                    @endif
                </a>
            </div>
        @endif
    @endauth

</header>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('app-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    if (sidebar) sidebar.classList.toggle('-translate-x-full');
    if (overlay) overlay.classList.toggle('hidden');
}
</script>