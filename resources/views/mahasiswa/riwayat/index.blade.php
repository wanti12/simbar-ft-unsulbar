@extends('mahasiswa.master')

@section('title', 'Riwayat Pengajuan & Peminjaman - SIMBAR FT-UNSUB')

@section('content')
    <div class="space-y-6">
        <!-- Header Section Khusus Riwayat -->
        <div>
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">Riwayat pengajuan & peminjaman</h2>
        </div>

        <!-- Panggil komponen tabelnya di sini -->
        @include('mahasiswa.riwayat.tabel-aktivitas')

    </div>
@endsection