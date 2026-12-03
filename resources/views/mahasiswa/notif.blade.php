@extends('mahasiswa.master')

@section('title', 'Notifikasi Mahasiswa - SIMBAR FT-UNSUB')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl md:text-2xl font-black text-gray-900">Notifikasi Peminjaman</h1>
        <p class="text-xs text-gray-500 mt-1">Informasi keterlambatan pengembalian dan status pengajuan Anda.</p>
    </div>

    {{-- 1. TERLAMBAT MENGEMBALIKAN --}}
    @if($terlambats->isNotEmpty())
        <div class="space-y-3">
            <h2 class="text-sm font-bold text-rose-700 uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                Terlambat Mengembalikan ({{ $terlambats->count() }})
            </h2>
            @foreach($terlambats as $item)
                <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-rose-900">
                            {{ $item->barang->nama_barang ?? 'Barang' }}
                            <span class="text-xs font-normal text-rose-700">({{ $item->barang->kode_barang ?? '-' }})</span>
                        </p>
                        <p class="text-xs text-rose-700 mt-1">
                            Batas kembali: <span class="font-bold">{{ \Carbon\Carbon::parse($item->batas_pengembalian)->format('d M Y, H:i') }}</span>
                            — segera kembalikan ke Ruang Staff Fakultas Teknik.
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-rose-600 text-white self-start sm:self-center shrink-0">
                        Terlambat
                    </span>
                </div>
            @endforeach
        </div>
    @endif

    {{-- 2. PENGAJUAN DITERIMA --}}
    @if($diterimas->isNotEmpty())
        <div class="space-y-3">
            <h2 class="text-sm font-bold text-emerald-700 uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                Pengajuan Diterima ({{ $diterimas->count() }})
            </h2>
            @foreach($diterimas as $item)
                <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-emerald-900">
                            {{ $item->barang->nama_barang ?? 'Barang' }}
                            <span class="text-xs font-normal text-emerald-700">({{ $item->barang->kode_barang ?? '-' }})</span>
                        </p>
                        <p class="text-xs text-emerald-700 mt-1">
                            Pengajuan Anda disetujui. Batas pengembalian:
                            <span class="font-bold">{{ \Carbon\Carbon::parse($item->batas_pengembalian)->format('d M Y, H:i') }}</span>
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-600 text-white self-start sm:self-center shrink-0">
                        Disetujui
                    </span>
                </div>
            @endforeach
        </div>
    @endif

    {{-- 3. PENGAJUAN DITOLAK --}}
    @if($ditolaks->isNotEmpty())
        <div class="space-y-3">
            <h2 class="text-sm font-bold text-gray-600 uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="x-circle" class="w-4 h-4"></i>
                Pengajuan Ditolak ({{ $ditolaks->count() }})
            </h2>
            @foreach($ditolaks as $item)
                <div class="bg-gray-50 border border-gray-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-gray-800">
                            {{ $item->barang->nama_barang ?? 'Barang' }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            Pengajuan pada {{ \Carbon\Carbon::parse($item->waktu_mulai)->format('d M Y, H:i') }} tidak disetujui.
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-gray-200 text-gray-700 self-start sm:self-center shrink-0">
                        Ditolak
                    </span>
                </div>
            @endforeach
        </div>
    @endif

    {{-- JIKA TIDAK ADA NOTIFIKASI --}}
    @if($terlambats->isEmpty() && $diterimas->isEmpty() && $ditolaks->isEmpty())
        <div class="bg-white border border-gray-200 rounded-2xl p-8 text-center">
            <p class="text-sm font-semibold text-gray-500">Belum ada notifikasi saat ini.</p>
        </div>
    @endif
</div>
@endsection