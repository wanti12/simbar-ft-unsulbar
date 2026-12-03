@extends('mahasiswa.master')

@section('title', 'Dashboard Mahasiswa - SIMBAR FT-UNSUB')

@section('content')
    <!-- Ringkasan Status -->
    <p class="text-2xl font-black text-gray-900">Ringkasan Aktivitas Anda</p>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-6">
        <div class="card-3d bg-white p-8 rounded-2xl space-y-4 shadow-[0_15px_35px_rgba(0,0,0,0.08)] transition-all duration-300"
            style="border: 2px solid #dadfe5 !important;">
            <div class="flex items-center justify-between text-gray-500">
                <span class="text-[11px] font-bold uppercase tracking-wider">Menunggu Persetujuan</span>
                <i data-lucide="package-check" class="w-5 h-5 text-emerald-600"></i>
            </div>
            <p class="text-2xl font-black text-gray-900">{{ $jumlahMenunggu ?? 0 }} Pengajuan</p>
            <p class="text-[11px] text-gray-400">Pengajuan menunggu persetujuan</p>
        </div>

        <div class="card-3d bg-white p-8 rounded-2xl space-y-4 shadow-[0_15px_35px_rgba(0,0,0,0.08)] transition-all duration-300"
            style="border: 2px solid #dadfe5 !important;">
            <div class="flex items-center justify-between text-gray-500">
                <span class="text-[11px] font-bold uppercase tracking-wider">Sedang Dipinjam</span>
                <i data-lucide="clock" class="w-5 h-5 text-amber-500"></i>
            </div>
            <p class="text-2xl font-black text-gray-900">{{ $jumlahDipinjam ?? 0 }} Barang</p>
            <p class="text-[11px] text-gray-400">Sedang Saya Pinjam</p>
        </div>

        <div class="card-3d bg-white p-8 rounded-2xl space-y-4 shadow-[0_15px_35px_rgba(0,0,0,0.08)] transition-all duration-300"
            style="border: 2px solid #dadfe5 !important;">
            <div class="flex items-center justify-between text-gray-500">
                <span class="text-[11px] font-bold uppercase tracking-wider">Total Riwayat</span>
                <i data-lucide="history" class="w-5 h-5 text-brand-800"></i>
            </div>
            <p class="text-2xl font-black text-gray-900">{{ $totalRiwayat ?? 0 }} Kali</p>
            <p class="text-[11px] text-gray-400">Total pengajuan & peminjaman</p>
        </div>
    </div>

    <!-- Bagian Aktivitas / Tabel yang dihubungkan dengan komponen -->
    <div class="space-y-6 mt-8 w-full">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">Aktivitas Peminjaman Terbaru</h2>
        </div>

        <!-- Panggil komponen tabel aktivitas di sini -->
        @include('mahasiswa.riwayat.tabel-aktivitas')
    </div>
@endsection