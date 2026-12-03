<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SIMBAR FT-UNSUB</title>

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

    <!-- Header Navigation Back -->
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
        <div class="w-full max-w-md">

            <!-- Card Putih dengan Efek Timbul (Shadow & Border) -->
            <div
                class="bg-white/95 backdrop-blur-md border border-gray-200/90 rounded-3xl p-6 sm:p-8 shadow-2xl shadow-gray-400/50 space-y-6">

                <!-- Header -->
                <div class="text-left space-y-1">
                    <h2 class="text-2xl font-black text-gray-900 tracking-tight">Daftar akun mahasiswa</h2>
                    <p class="text-xs text-gray-500 font-medium leading-relaxed">Buat akun untuk mengajukan peminjaman
                        barang fakultas.</p>
                </div>

                <!-- Pesan Error Validasi -->
                @if ($errors->any())
                    <div
                        class="bg-rose-100 border border-rose-300 text-rose-800 px-4 py-3 rounded-xl text-xs font-bold space-y-1">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form Register -->
                <form action="/register" method="POST" class="space-y-4">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div class="space-y-1.5">
                        <label for="name" class="block text-xs font-bold text-gray-700">Nama Lengkap</label>
                        <input type="text" id="name" name="name" required placeholder="Nama lengkap"
                            class="w-full px-4 py-3 bg-gray-200/90 border border-gray-300 rounded-xl text-xs focus:outline-none focus:border-brand-800 focus:bg-white transition-all font-medium text-gray-800">
                    </div>

                    <!-- NIM -->
                    <div class="space-y-1.5">
                        <label for="nim" class="block text-xs font-bold text-gray-700">NIM</label>
                        <input type="text" id="nim" name="nim" required placeholder="D022xxx"
                            class="w-full px-4 py-3 bg-gray-200/90 border border-gray-300 rounded-xl text-xs focus:outline-none focus:border-brand-800 focus:bg-white transition-all font-medium text-gray-800">
                    </div>

                    <!-- Email -->
                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs font-bold text-gray-700">Email</label>
                        <input type="email" id="email" name="email" required placeholder="nama@gmail.com"
                            class="w-full px-4 py-3 bg-gray-200/90 border border-gray-300 rounded-xl text-xs focus:outline-none focus:border-brand-800 focus:bg-white transition-all font-medium text-gray-800">
                    </div>

                    <!-- Password & Konfirmasi (Grid 2 Kolom) -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label for="password" class="block text-xs font-bold text-gray-700">Password</label>
                            <input type="password" id="password" name="password" required placeholder="••••••••"
                                class="w-full px-4 py-3 bg-gray-200/90 border border-gray-300 rounded-xl text-xs focus:outline-none focus:border-brand-800 focus:bg-white transition-all font-medium text-gray-800">
                        </div>

                        <div class="space-y-1.5">
                            <label for="password_confirmation"
                                class="block text-xs font-bold text-gray-700">Konfirmasi</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                placeholder="••••••••"
                                class="w-full px-4 py-3 bg-gray-200/90 border border-gray-300 rounded-xl text-xs focus:outline-none focus:border-brand-800 focus:bg-white transition-all font-medium text-gray-800">
                        </div>
                    </div>

                    <!-- Submit Button (Full Maroon dengan efek timbul/3D) -->
                    <button type="submit"
                        class="btn-3d w-full bg-brand-900 hover:bg-brand-950 text-white font-bold py-3.5 rounded-xl transition-all shadow-lg shadow-brand-900/30 text-xs tracking-wide cursor-pointer mt-2">
                        Daftar Sekarang
                    </button>
                </form>

                <!-- Footer Link -->
                <div class="text-center text-xs text-gray-600 pt-2 border-t border-gray-100">
                    Sudah punya akun?
                    <a href="/login" class="font-bold text-brand-900 hover:underline">Masuk</a>
                </div>

            </div>

        </div>
    </main>


    <!-- Footer Full-Width Clean -->
    <footer class="w-full bg-white border-t border-gray-200 py-3.5">
        <div class="max-w-7xl mx-auto px-4 text-center text-xs text-gray-500 font-medium">
            &copy; 2026 SIMBAR FT-UNSUB • Kelompok 2 Informatika D
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>
