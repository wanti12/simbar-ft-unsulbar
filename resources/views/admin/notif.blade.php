
@extends('admin.master')

@section('title', 'Notifikasi - SIMBAR')

@section('content')

<div class="space-y-6">

    <!-- HEADER HALAMAN -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                Notifikasi
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Informasi peminjaman barang yang melewati batas pengembalian.
            </p>
        </div>

       
    </div>

 

    <!-- DAFTAR NOTIFIKASI -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <!-- HEADER CARD -->
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-black text-gray-900 text-base">
                    Daftar Keterlambatan
                </h3>
                <p class="text-xs text-gray-500 mt-1">
                    Daftar mahasiswa yang belum mengembalikan barang.
                </p>
            </div>

            <span class="px-3 py-1.5 bg-red-50 text-red-600 text-xs font-bold rounded-lg">
                Perlu Tindakan
            </span>
        </div>

        <!-- ISI NOTIFIKASI -->
        <div class="divide-y divide-gray-100">

            @forelse($notifikasis as $notifikasi)

                <div class="p-5 sm:px-6 hover:bg-gray-50/80 transition duration-200">

                    <div class="flex items-start gap-4">

                        <!-- ICON -->
                        <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>
                        </div>

                        <!-- INFORMASI PEMINJAMAN -->
                        <div class="flex-1 min-w-0">

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                                <div>
                                    <h4 class="text-sm font-black text-gray-900">
                                        Keterlambatan Pengembalian Barang
                                    </h4>

                                    <p class="text-xs text-gray-500 mt-1">
                                        Peminjaman oleh
                                        <span class="font-bold text-gray-700">
                                            {{ $notifikasi->user->name ?? 'Pengguna tidak ditemukan' }}
                                        </span>
                                    </p>
                                </div>

                                <span class="inline-flex items-center gap-1.5 w-fit px-2.5 py-1 bg-red-50 text-red-600 rounded-lg text-[11px] font-black">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                    TERLAMBAT
                                </span>

                            </div>

                            <!-- DETAIL BARANG -->
                            <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3">

                                <div class="flex items-center gap-2 text-xs text-gray-600">
                                    <i data-lucide="package" class="w-4 h-4 text-gray-400"></i>
                                    <span>
                                        Barang:
                                        <strong class="text-gray-800">
                                            {{ $notifikasi->barang->nama_barang ?? '-' }}
                                        </strong>
                                    </span>
                                </div>

                                <div class="flex items-center gap-2 text-xs text-gray-600">
                                    <i data-lucide="calendar-clock" class="w-4 h-4 text-gray-400"></i>
                                    <span>
                                        Batas pengembalian:
                                        <strong class="text-gray-800">
                                            {{ $notifikasi->batas_pengembalian->format('d M Y, H:i') }}
                                        </strong>
                                    </span>
                                </div>

                            </div>

                            <!-- DURASI KETERLAMBATAN -->
                            <div class="mt-3 flex items-center gap-2 text-xs font-bold text-red-600">
                                <i data-lucide="clock" class="w-4 h-4"></i>
                                Terlambat
                                {{ $notifikasi->batas_pengembalian->diffForHumans() }}
                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <!-- JIKA TIDAK ADA NOTIFIKASI -->
                <div class="py-16 px-6 flex flex-col items-center justify-center text-center">

                    <div class="w-20 h-20 rounded-full bg-green-50 flex items-center justify-center mb-4">
                        <i data-lucide="check-circle-2" class="w-10 h-10 text-green-500"></i>
                    </div>

                    <h3 class="text-base font-black text-gray-900">
                        Tidak Ada Keterlambatan
                    </h3>

                    <p class="text-sm text-gray-500 mt-2 max-w-sm">
                        Saat ini tidak terdapat peminjaman yang melewati batas pengembalian.
                        Semua pengembalian barang terpantau dengan baik.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection
