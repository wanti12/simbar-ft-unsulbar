<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMBAR - Admin Staf Lab')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-slate-100 via-gray-200 to-slate-200 font-sans text-gray-800 h-screen flex flex-col selection:bg-brand-800 selection:text-white antialiased overflow-hidden">
    
    <!-- 1. SEMUA MODAL POP-UP DILETAKKAN DI SINI (PALING ATAS BODY) -->
    @include('admin.barang.tambah')
    @include('admin.barang.edit')
    @include('admin.barang.qr')
    @include('admin.pengajuan.detail')
    @include('admin.monitoring.detail')

    <!-- 2. Header Merentang Penuh di Paling Atas -->
    @include('header')

    <!-- 3. Kontainer Utama di Bawah Header (Grid Samping: Sidebar Kiri & Konten Kanan) -->
    <div class="flex flex-1 h-[calc(100vh-5rem)] overflow-hidden relative">
        
        <!-- Sidebar Kiri (Admin Nav) -->
        @include('admin.nav')

        <!-- Area Sebelah Kanan (Konten & Footer yang bisa di-scroll) -->
        <div class="flex-1 flex flex-col h-full overflow-hidden relative">
            
            <!-- Area Konten Utama -->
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