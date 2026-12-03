@extends('superadmin.master')

@section('title', 'Dashboard Super Admin - SIMBAR FT-UNSULBAR')

@section('content')
    <div class="space-y-6">
        
        <!-- Header Section -->
        <div>
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">Dashboard Super Admin</h2>
        </div>

        <!-- Grid 4 Kartu Statistik 3D Glassmorphic -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <!-- Card 1: Total Pengguna -->
            <div class="bg-white/95 backdrop-blur-xl border border-gray-200/80 p-6 rounded-3xl shadow-xl transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:border-brand-800/40 space-y-2">
                <span class="text-3xl sm:text-4xl font-black text-gray-900 tracking-tight">{{ $totalPengguna ?? 0 }}</span>
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider block">Total Pengguna</span>
            </div>

            <!-- Card 2: Mahasiswa -->
            <div class="bg-white/95 backdrop-blur-xl border border-gray-200/80 p-6 rounded-3xl shadow-xl transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:border-brand-800/40 space-y-2">
                <span class="text-3xl sm:text-4xl font-black text-gray-900 tracking-tight">{{ $totalMahasiswa ?? 0 }}</span>
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider block">Mahasiswa</span>
            </div>

            <!-- Card 3: Admin -->
            <div class="bg-white/95 backdrop-blur-xl border border-gray-200/80 p-6 rounded-3xl shadow-xl transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:border-brand-800/40 space-y-2">
                <span class="text-3xl sm:text-4xl font-black text-gray-900 tracking-tight">{{ $totalAdmin ?? 0 }}</span>
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider block">Admin</span>
            </div>

            <!-- Card 4: Super Admin -->
            <div class="bg-white/95 backdrop-blur-xl border border-gray-200/80 p-6 rounded-3xl shadow-xl transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:border-brand-800/40 space-y-2">
                <span class="text-3xl sm:text-4xl font-black text-gray-900 tracking-tight">{{ $totalSuperAdmin ?? 0 }}</span>
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider block">Super Admin</span>
            </div>

        </div>

    </div>
@endsection