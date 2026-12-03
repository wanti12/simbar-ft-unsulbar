<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMBAR FT-UNSUB</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-gradient-to-br from-slate-100 via-gray-300 to-slate-200 font-sans text-gray-800 min-h-screen flex flex-col justify-between selection:bg-brand-800 selection:text-white relative overflow-x-hidden">

    <!-- Ambient Light Background -->
    <div
        class="fixed top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-gradient-to-tr from-brand-800/10 via-red-500/5 to-transparent rounded-full blur-3xl pointer-events-none -z-10">
    </div>

    <header class="w-full px-4 sm:px-6 py-4">
        <div
            class="max-w-7xl mx-auto bg-brand-900 text-white shadow-xl shadow-brand-950/20 rounded-3xl px-6 py-4 flex items-center justify-between gap-4 border border-brand-950/30 relative overflow-hidden">

            <!-- Bagian Kiri: Logo Gambar & Judul -->
            <div class="flex items-center gap-4 relative z-10">
                <!-- Wadah Gambar Logo -->
                <div
                    class="bg-white/10 backdrop-blur-md p-2 rounded-2xl border border-white/20 flex items-center justify-center shadow-inner w-14 h-14 shrink-0 overflow-hidden">
                    <!-- Ganti path/src di bawah ini dengan direktori file logo kamu nanti (contoh: asset('images/logo.png')) -->
                    <img src="{{ asset('img/logo.png') }}" alt="Logo SIMBAR"
                        class="w-full h-full object-contain drop-shadow-md">
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-wider uppercase drop-shadow-sm">SIMBAR</h1>
                    <p class="text-[11px] sm:text-xs text-gray-200 font-medium tracking-wide drop-shadow-sm">
                        Sistem Informasi Monitoring Peminjaman Barang - Fakultas Teknik Unsulbar
                    </p>
                </div>
            </div>

        </div>
    </header>


    <!-- Main Content Centered Card -->
    <main class="flex-grow flex items-center justify-center px-4 py-8">
        <!-- Max Width Kompak (max-w-sm) -->
        <div class="w-full max-w-sm">

            <!-- Card dengan Efek Timbul yang Lebih Kuat & Elegan -->
            <div
                class="bg-white/95 backdrop-blur-md border border-gray-200/90 rounded-3xl p-6 sm:p-8 shadow-[0_20px_50px_rgba(0,0,0,0.15)] shadow-brand-950/10 space-y-6">

                <!-- Brand Header -->
                <div class="text-left space-y-1">
                    <h2 class="text-2xl font-black text-gray-900 tracking-tight">Masuk ke SIMBAR</h2>
                    <p class="text-xs text-gray-500 font-medium leading-relaxed">Gunakan akun yang terdaftar sesuai
                        peran anda di Fakultas Teknik</p>
                </div>

                <!-- Notifikasi Error jika Login Gagal -->
                @if (session()->has('loginError'))
                    <div
                        class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-2xl text-xs font-bold flex items-center gap-2 shadow-sm">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                        <span>{{ session('loginError') }}</span>
                    </div>
                @endif


                <!-- Form Login -->
                <form action="/login" method="POST" class="space-y-4">
                    @csrf

                    <!-- Input NIM atau Email -->
                    <div class="space-y-1.5">
                        <label for="login" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">NIM
                            atau Email</label>
                        <div class="relative">
                            <div
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>
                            <!-- Ubah name menjadi "login" -->
                            <input type="text" id="login" name="login" required
                                placeholder="Masukkan NIM atau Email"
                                class="w-full pl-10 pr-4 py-3 bg-gray-200/90 border border-gray-300 rounded-xl text-xs focus:outline-none focus:border-brand-800 focus:bg-white transition-all font-medium text-gray-800"
                                value="{{ old('login') }}">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="space-y-1.5">
                        <label for="password"
                            class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Password</label>
                        <div class="relative">
                            <div
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </div>
                            <input type="password" id="password" name="password" required placeholder="••••••••"
                                class="w-full pl-10 pr-4 py-3 bg-gray-200/90 border border-gray-300 rounded-xl text-xs focus:outline-none focus:border-brand-800 focus:bg-white transition-all font-medium text-gray-800">
                        </div>
                    </div>

                    <!-- Submit Button (Full Maroon dengan efek timbul 3D) -->
                    <button type="submit"
                        class="w-full bg-brand-900 hover:bg-brand-950 text-white font-bold py-3.5 rounded-xl transition-all shadow-lg shadow-brand-900/30 flex items-center justify-center gap-2 text-xs tracking-wide cursor-pointer mt-2">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        Masuk Sekarang
                    </button>
                </form>

                <!-- Footer Link -->
                <div class="pt-3 border-t border-gray-100 text-center text-xs text-gray-600">
                    Belum punya akun?
                    <a href="/register" class="font-bold text-brand-900 hover:underline">Daftar Akun Baru</a>
                </div>

            </div>

        </div>
    </main>

    <!-- Footer Full-Width Clean -->
    <footer class="w-full bg-white border-t border-gray-200 py-3.5">
        <div class="max-w-7xl mx-auto px-4 text-center text-xs text-gray-500 font-medium">
            &copy; 2026 SIMBAR • Fakultas Teknik Universitas Sulawesi Barat.
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>
