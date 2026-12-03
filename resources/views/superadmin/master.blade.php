<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMBAR - Sistem Informasi Monitoring Barang')</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-slate-100 via-gray-300 to-slate-200 font-sans text-gray-800 h-screen flex flex-col selection:bg-brand-800 selection:text-white antialiased overflow-hidden">

    @include('superadmin.kelola-pengguna.tambah')
    @include('superadmin.kelola-pengguna.edit')


    <!-- 1. Header Merentang Penuh di Paling Atas -->
    @include('header')

    <!-- 2. Kontainer Utama di Bawah Header (Sidebar Kiri & Konten Kanan) -->
    <div class="flex flex-1 h-[calc(100vh-5rem)] overflow-hidden relative">
        
        <!-- Sidebar Super Admin -->
        @include('superadmin.nav')

        <!-- Area Sebelah Kanan (Konten & Footer yang bisa di-scroll) -->
        <div class="flex-1 flex flex-col h-full overflow-hidden relative">
            
            <!-- Konten Utama -->
            <main class="flex-1 overflow-y-auto pb-20">
                <div class="max-w-7xl mx-auto px-6 py-8 w-full space-y-8">
                    @yield('content')
                </div>
            </main>

            <!-- Footer Fixed di Bawah Layar Kanan -->
            @include('footer')

        </div>

    </div>

    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>

</html>