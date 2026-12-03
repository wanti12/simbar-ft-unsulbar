<!-- Sidebar Navigasi Kiri Admin SIMBAR Sesuai Desain Laporan -->
<!-- Overlay gelap di HP -->
<div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden"></div>

<aside id="app-sidebar"
    class="fixed inset-y-0 left-0 z-50 transform -translate-x-full transition-transform duration-300 md:static md:translate-x-0 w-64 bg-white/95 backdrop-blur-xl border-r border-gray-200/80 h-full p-5 flex flex-col justify-between shadow-[8px_0_25px_-5px_rgba(0,0,0,0.08)] shrink-0 overflow-y-auto">
    <div class="space-y-6">

        <!-- Menu Navigation Vertikal Admin Sesuai Acuan -->
        <nav class="space-y-2 font-bold text-xs">

            <!-- 1. Dashboard -->
            <a href="/admin/dashboard"
                class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-300 {{ Request::is('admin/dashboard') ? 'bg-gradient-to-r from-brand-800 to-brand-900 text-white shadow-lg shadow-brand-800/30 -translate-y-0.5 border border-white/10' : 'text-gray-600 hover:text-brand-800 hover:bg-gray-100/80 hover:translate-x-1' }}">
                <i data-lucide="home" class="w-4 h-4"></i>
                <span>Dashboard</span>
            </a>

            <!-- 2. Kelola Barang -->
            <a href="/admin/barang"
                class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-300 {{ Request::is('admin/barang*') ? 'bg-gradient-to-r from-brand-800 to-brand-900 text-white shadow-lg shadow-brand-800/30 -translate-y-0.5 border border-white/10' : 'text-gray-600 hover:text-brand-800 hover:bg-gray-100/80 hover:translate-x-1' }}">
                <i data-lucide="package" class="w-4 h-4"></i>
                <span>Kelola Barang</span>
            </a>

            <!-- 3. Pengajuan -->
            <a href="/admin/pengajuan"
                class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-300 {{ Request::is('admin/pengajuan*') ? 'bg-gradient-to-r from-brand-800 to-brand-900 text-white shadow-lg shadow-brand-800/30 -translate-y-0.5 border border-white/10' : 'text-gray-600 hover:text-brand-800 hover:bg-gray-100/80 hover:translate-x-1' }}">
                <i data-lucide="inbox" class="w-4 h-4"></i>
                <span>Pengajuan</span>
            </a>

            <!-- 4. Monitoring -->
            <a href="/admin/monitoring"
                class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-300 {{ Request::is('admin/monitoring*') ? 'bg-gradient-to-r from-brand-800 to-brand-900 text-white shadow-lg shadow-brand-800/30 -translate-y-0.5 border border-white/10' : 'text-gray-600 hover:text-brand-800 hover:bg-gray-100/80 hover:translate-x-1' }}">
                <i data-lucide="activity" class="w-4 h-4"></i>
                <span>Monitoring</span>
            </a>

            <!-- 5. Riwayat -->
            <a href="/admin/riwayat"
                class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-300 {{ Request::is('admin/riwayat*') ? 'bg-gradient-to-r from-brand-800 to-brand-900 text-white shadow-lg shadow-brand-800/30 -translate-y-0.5 border border-white/10' : 'text-gray-600 hover:text-brand-800 hover:bg-gray-100/80 hover:translate-x-1' }}">
                <i data-lucide="clock" class="w-4 h-4"></i>
                <span>Riwayat</span>
            </a>
        </nav>
    </div>

    <!-- Bottom Action: Profil Admin (Wanti - Staf Fakultas) & Keluar -->
    <div class="pt-4 border-t border-gray-100 space-y-3">
        <div
            class="group bg-gradient-to-br from-gray-50 to-gray-100/80 hover:bg-white border border-gray-200/80 hover:border-brand-800/30 p-3 rounded-2xl flex items-center gap-3 shadow-sm hover:shadow-lg hover:shadow-brand-800/10 transition-all duration-300 hover:-translate-y-0.5 cursor-pointer">

            <!-- Avatar Huruf Depan Otomatis -->
            <div
                class="w-9 h-9 bg-gradient-to-br from-brand-800 to-brand-900 text-white rounded-full flex items-center justify-center font-bold text-sm shadow-md shadow-brand-800/25 border border-white/20 transition-transform duration-300 group-hover:scale-110">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div class="overflow-hidden">
                <!-- Nama Akun yang Sedang Login -->
                <p class="text-xs font-bold text-gray-900 group-hover:text-brand-800 transition-colors truncate">
                    {{ Auth::user()->name }}
                </p>

                <!-- Role / Peran Akun yang Sedang Login -->
                <p class="text-[10px] text-gray-500 font-medium truncate capitalize">
                    {{ str_replace('_', ' ', Auth::user()->role) }}
                </p>
            </div>
        </div>

        <!-- Tombol Keluar (Menggunakan Form POST yang Aman) -->
        <form action="/logout" method="POST" class="w-full">
            @csrf
            <button type="submit"
                class="flex items-center justify-center gap-2.5 px-4 py-2.5 rounded-xl text-xs font-bold text-rose-700 bg-rose-50 hover:bg-brand-900 hover:text-white transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-brand-900/25 w-full cursor-pointer">
                <i data-lucide="log-out" class="w-4 h-4"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>

</aside>
