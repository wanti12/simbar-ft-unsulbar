<!-- SIDEBAR SUPER ADMIN RESPONSIF -->
<!-- Overlay gelap di HP -->
<div id="sidebar-overlay" onclick="toggleSidebar()"
    class="fixed inset-0 bg-black/50 z-40 hidden md:hidden"></div>

<aside id="app-sidebar"
    class="fixed inset-y-0 left-0 z-50 transform -translate-x-full transition-transform duration-300 md:static md:translate-x-0 w-64 bg-white border-r border-gray-300/85 flex flex-col shrink-0 h-full shadow-sm">
    <!-- Menu Navigasi Atas -->
    <div class="p-4 space-y-1.5 overflow-y-auto flex-1">
        <a href="/superadmin/dashboard"
            class="flex items-center gap-3 px-4 py-3 rounded-2xl text-xs font-bold transition-all {{ Request::is('superadmin/dashboard*') ? 'bg-brand-900 text-white shadow-md shadow-brand-900/20' : 'text-gray-600 hover:bg-gray-100' }}">
            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
            <span>Dashboard</span>
        </a>
        <a href="/superadmin/kelola-pengguna"
            class="flex items-center gap-3 px-4 py-3 rounded-2xl text-xs font-bold transition-all {{ Request::is('superadmin/kelola-pengguna*') ? 'bg-brand-900 text-white shadow-md shadow-brand-900/20' : 'text-gray-600 hover:bg-gray-100' }}">
            <i data-lucide="users" class="w-4 h-4"></i>
            <span>Kelola Pengguna</span>
        </a>
    </div>

    <!-- Profil Super Admin & Logout -->
    <div
        class="p-4 border-t border-gray-100 space-y-3 bg-white/90 backdrop-blur-md shrink-0 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.02)]">

        <!-- Card Profil -->
        <div
            class="flex items-center gap-3 px-3 py-2.5 bg-gray-50/90 rounded-2xl border border-gray-100 transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:border-brand-800 hover:shadow-md group cursor-pointer">

            <!-- Avatar Huruf Inisial Otomatis -->
            <div
                class="w-9 h-9 bg-gradient-to-br from-brand-800 to-brand-900 text-white rounded-xl font-black flex items-center justify-center text-xs shadow-md shadow-brand-800/20 transition-transform duration-300 group-hover:scale-105">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div class="overflow-hidden">
                <!-- Nama Akun yang Login -->
                <h4 class="text-xs font-black text-gray-900 truncate group-hover:text-brand-900 transition-colors">
                    {{ Auth::user()->name }}
                </h4>

                <!-- Role / Peran Akun yang Login -->
                <span class="text-[10px] text-gray-500 font-bold block capitalize">
                    {{ str_replace('_', ' ', Auth::user()->role) }}
                </span>
            </div>
        </div>

        <!-- Tombol Keluar -->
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
