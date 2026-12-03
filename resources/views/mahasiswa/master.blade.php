<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMBAR - Mahasiswa')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-gradient-to-br from-slate-100 via-gray-200 to-slate-200 font-sans text-gray-800 h-screen flex flex-col selection:bg-brand-800 selection:text-white antialiased overflow-hidden">


    @include('mahasiswa.barang.detail')
    @include('mahasiswa.barang.pinjam')


    <!-- Header -->
    @include('header')

    <!-- Layout Utama (Sidebar & Konten) -->
    <div class="flex flex-1 h-[calc(100vh-5rem)] overflow-hidden relative">
        @include('mahasiswa.nav')

        <!-- Area Konten Utama (Bisa di-scroll, diberi pb-20 agar card terbawah tidak tertutup footer) -->
        <div class="flex-1 flex flex-col h-full overflow-hidden relative">
            <main class="flex-1 overflow-y-auto pb-20">
                <div class="max-w-7xl mx-auto px-6 py-8 w-full space-y-8">
                    @yield('content')
                </div>
            </main>

            <!-- Footer Fixed di Bawah Layar (Menempel permanen tidak ikut terscroll) -->
            @include('footer')
        </div>

        <!-- LETAKKAN POP-UP DI LUAR KONTAINER UTAMA -->
        @include('mahasiswa.barang.detail')
        @include('mahasiswa.barang.pinjam')

        <script>
            lucide.createIcons();
        </script>
        @stack('scripts')
</body>

</html>
