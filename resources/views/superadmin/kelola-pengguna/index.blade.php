@extends('superadmin.master')

@section('title', 'Kelola Pengguna - SIMBAR FT-UNSULBAR')

@section('content')
    @php
        $listUsers = $users ?? collect();
    @endphp

    <div class="space-y-6">

        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Kelola pengguna & hak akses</h2>
            </div>

            <!-- Tombol Tambah Pengguna 3D -->
            <button type="button" onclick="openModalTambahPengguna()"
                class="btn-3d px-5 py-2.5 bg-gradient-to-r from-brand-800 to-brand-900 hover:from-brand-900 hover:to-black text-white font-black rounded-xl transition-all shadow-md shadow-brand-800/25 cursor-pointer inline-flex items-center gap-2 text-xs">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Pengguna</span>
            </button>
        </div>

        <!-- Notifikasi Sukses / Error -->
        @if (session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-xl text-xs font-bold">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-rose-100 border border-rose-400 text-rose-800 px-4 py-3 rounded-xl text-xs font-bold">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-rose-100 border border-rose-400 text-rose-800 px-4 py-3 rounded-xl text-xs font-bold">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Tabel Kelola Pengguna 3D Glassmorphic -->
        <div class="bg-white/95 backdrop-blur-xl border border-gray-200/80 rounded-3xl p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <h3 class="text-base font-black text-gray-900 tracking-tight">Daftar Akun Pengguna</h3>
                <span class="text-xs font-bold text-gray-500 bg-gray-100 px-3 py-1 rounded-xl">
                    Total: {{ $listUsers->count() }} Pengguna
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-separate border-spacing-y-3">
                    <thead>
                        <tr class="text-gray-500 font-bold uppercase tracking-wider text-[11px]">
                            <th class="py-2.5 px-4">Nama</th>
                            <th class="py-2.5 px-4">Email</th>
                            <th class="py-2.5 px-4">NIM / NIP</th>
                            <th class="py-2.5 px-4">Role</th>
                            <th class="py-2.5 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="font-medium text-gray-700">
                        @forelse ($listUsers as $user)
                            @php
                                $roleLower = strtolower(trim($user->role ?? 'mahasiswa'));
                                if (in_array($roleLower, ['superadmin', 'super_admin', 'super admin', 'super-admin'])) {
                                    $roleLabel = 'Super Admin';
                                    $badgeStyle = 'bg-purple-50 text-purple-800 border-purple-200';
                                    $dotStyle = 'bg-purple-600';
                                } elseif (in_array($roleLower, ['admin', 'staff'])) {
                                    $roleLabel = 'Admin';
                                    $badgeStyle = 'bg-emerald-50 text-emerald-800 border-emerald-200';
                                    $dotStyle = 'bg-emerald-600';
                                } else {
                                    $roleLabel = 'Mahasiswa';
                                    $badgeStyle = 'bg-blue-50 text-blue-800 border-blue-200';
                                    $dotStyle = 'bg-blue-600';
                                }
                            @endphp

                            <tr
                                class="bg-white/80 hover:bg-white rounded-2xl border border-gray-200/70 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-brand-800/40 group">
                                <td
                                    class="py-4 px-4 rounded-l-2xl font-bold text-gray-900 group-hover:text-brand-800 transition-colors">
                                    {{ $user->name }}
                                </td>
                                <td class="py-4 px-4 text-gray-600 font-medium">
                                    {{ $user->email }}
                                </td>
                                <td class="py-4 px-4 font-semibold text-gray-800">
                                    {{ $user->nim ?? '-' }}
                                </td>
                                <td class="py-4 px-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3.5 py-1 {{ $badgeStyle }} border rounded-full font-bold text-[11px] shadow-xs">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $dotStyle }}"></span>
                                        <span>{{ $roleLabel }}</span>
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-center rounded-r-2xl">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}" data-email="{{ $user->email }}"
                                            data-nim="{{ $user->nim ?? '' }}" data-role="{{ $user->role }}"
                                            onclick="openModalUbahFromBtn(this)"
                                            class="btn-3d px-3.5 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-800 border border-gray-300/80 rounded-xl font-bold transition-all shadow-xs cursor-pointer text-[11px]">
                                            Ubah
                                        </button>

                                        <form action="{{ route('superadmin.users.destroy', $user->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ addslashes($user->name) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn-3d px-3.5 py-1.5 bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-700 hover:to-rose-800 text-white rounded-xl font-bold transition-all shadow-xs shadow-rose-600/20 cursor-pointer text-[11px]">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="py-8 text-center text-gray-500 font-medium bg-white rounded-2xl border border-gray-200/80">
                                    Belum ada akun pengguna terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    @include('superadmin.kelola-pengguna.tambah')
    @include('superadmin.kelola-pengguna.edit')
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
@endpush
