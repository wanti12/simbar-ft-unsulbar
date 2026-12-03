<!-- POP-UP FORM PENGAJUAN PEMINJAMAN (FIXED CENTERED OVERLAY) -->
<div id="popupFormPinjam"
    class="fixed inset-0 z-50 hidden bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div
        class="bg-white/95 backdrop-blur-xl border border-gray-200/80 rounded-3xl max-w-xl w-full p-6 sm:p-7 shadow-2xl space-y-5 my-auto max-h-[90vh] overflow-y-auto animate-in fade-in zoom-in duration-200">

        <!-- Header -->
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 bg-gradient-to-br from-brand-800 to-brand-900 text-white rounded-xl flex items-center justify-center font-bold shadow-md shadow-brand-800/20 border border-white/20">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-lg font-black text-gray-900 tracking-tight">Form Pengajuan Peminjaman</h3>
                    <p class="text-xs text-gray-500">Isi detail pengajuan peminjaman barang inventaris</p>
                </div>
            </div>
            <button type="button" onclick="closePinjam()"
                class="w-8 h-8 text-gray-400 hover:text-gray-700 rounded-full flex items-center justify-center hover:bg-gray-100 transition-colors cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Alert Sistem Otomatis -->
        <div class="bg-emerald-50/80 border border-emerald-200/80 p-3.5 rounded-2xl flex items-start gap-3 shadow-sm">
            <div
                class="w-6 h-6 bg-emerald-500 text-white rounded-lg flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                <i data-lucide="shield-check" class="w-4 h-4"></i>
            </div>
            <p class="text-xs text-emerald-800 font-medium leading-relaxed">
                Sistem akan memeriksa jadwal secara otomatis dan pengajuan yang bentrok dengan peminjaman lain pada
                barang yang sama.
            </p>
        </div>

        <!-- Form Body -->
        <!-- Form Body -->
        <form action="{{ route('mahasiswa.peminjaman.store') }}" method="POST"
            onsubmit="return validateFormPinjam(event)" class="space-y-4 text-xs">
            @csrf

            <!-- 1. Select Barang (Dinamis dari Database) -->
            <div class="space-y-1.5">
                <label class="font-bold text-gray-800 flex items-center gap-1.5">
                    <i data-lucide="box" class="w-3.5 h-3.5 text-brand-800"></i>
                    <span>Barang</span>
                </label>
                <div class="relative">
                    <select id="selectBarangPinjam" name="barang_id" required
                        class="w-full px-3.5 py-2.5 bg-gray-50/80 border border-gray-200 rounded-xl text-xs font-bold text-gray-800 focus:outline-none focus:border-brand-800 focus:bg-white transition-all shadow-sm appearance-none cursor-pointer">
                        @foreach ($barangs ?? collect() as $item)
                            @if ($item->status === 'Tersedia')
                                <option value="{{ $item->id }}">
                                    {{ $item->nama_barang }} ({{ $item->kode_barang }}) - Tersedia
                                </option>
                            @endif
                        @endforeach
                    </select>
                    <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                    </span>
                </div>
            </div>

            <!-- 2. Profil Peminjam (Dinamis dari User Login jika tersedia) -->
            <div class="space-y-2 pt-1">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="space-y-1">
                        <label class="font-bold text-gray-700 flex items-center gap-1">
                            <span>Nama peminjam</span>
                            <i data-lucide="lock" class="w-3 h-3 text-gray-400"></i>
                        </label>
                        <input type="text" value="{{ auth()->user()->name ?? 'Serli' }}" readonly
                            class="w-full px-3 py-2 bg-gray-100 border border-gray-200 rounded-xl text-xs font-bold text-gray-500 cursor-not-allowed">
                    </div>
                    <div class="space-y-1">
                        <label class="font-bold text-gray-700 flex items-center gap-1">
                            <span>NIM</span>
                            <i data-lucide="lock" class="w-3 h-3 text-gray-400"></i>
                        </label>
                        <input type="text" value="{{ auth()->user()->nim ?? 'D0223024' }}" readonly
                            class="w-full px-3 py-2 bg-gray-100 border border-gray-200 rounded-xl text-xs font-bold text-gray-500 cursor-not-allowed">
                    </div>
                    <div class="space-y-1">
                        <label class="font-bold text-gray-700 flex items-center gap-1">
                            <span>Email</span>
                            <i data-lucide="lock" class="w-3 h-3 text-gray-400"></i>
                        </label>
                        <input type="email" value="{{ auth()->user()->email ?? 'Serli@gmail.com' }}" readonly
                            class="w-full px-3 py-2 bg-gray-100 border border-gray-200 rounded-xl text-xs font-bold text-gray-500 cursor-not-allowed">
                    </div>
                </div>
                <p class="text-[10px] text-gray-400 font-medium flex items-center gap-1">
                    <i data-lucide="lock" class="w-3 h-3"></i>
                    <span>Terisi otomatis dari akun, tidak bisa diubah.</span>
                </p>
            </div>

            <!-- 3. Waktu Mulai & Batas Pengembalian -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                <div class="space-y-1">
                    <label class="font-bold text-gray-800">Waktu mulai</label>
                    <input type="datetime-local" id="waktuMulai" name="waktu_mulai" onchange="handleWaktuMulaiChange()"
                        required
                        class="w-full px-3.5 py-2.5 bg-gray-50/80 border border-gray-200 rounded-xl text-xs font-medium text-gray-800 focus:outline-none focus:border-brand-800 focus:bg-white transition-all shadow-sm">
                </div>
                <div class="space-y-1">
                    <label class="font-bold text-gray-800">Batas pengembalian</label>
                    <input type="datetime-local" id="waktuKembali" name="batas_pengembalian"
                        onchange="handleWaktuKembaliChange()" required
                        class="w-full px-3.5 py-2.5 bg-gray-50/80 border border-gray-200 rounded-xl text-xs font-medium text-gray-800 focus:outline-none focus:border-brand-800 focus:bg-white transition-all shadow-sm">
                </div>
            </div>

            <!-- Alert Pesan Error Tanggal -->
            <div id="errorDateAlert"
                class="hidden bg-rose-50 border border-rose-200/80 text-rose-700 p-3 rounded-xl text-[11px] font-bold items-center gap-2 animate-in fade-in">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                <span>Waktu pengembalian tidak boleh lebih awal atau sama dengan waktu mulai!</span>
            </div>

            <!-- 4. Keperluan Peminjaman -->
            <div class="space-y-1 pt-1">
                <label class="font-bold text-gray-800">Keperluan peminjaman</label>
                <textarea name="keperluan" rows="3" placeholder="Jelaskan keperluan penggunaan barang secara rinci..." required
                    class="w-full px-3.5 py-2.5 bg-gray-50/80 border border-gray-200 rounded-xl text-xs font-medium text-gray-800 focus:outline-none focus:border-brand-800 focus:bg-white transition-all shadow-sm"></textarea>
            </div>

            <!-- Footer Action Button -->
            <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-3">
                <button type="button" onclick="closePinjam()"
                    class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="btn-3d px-6 py-2.5 bg-gradient-to-r from-brand-800 to-brand-900 hover:from-brand-900 hover:to-black text-white font-black rounded-xl text-xs shadow-lg shadow-brand-800/25 flex items-center gap-2 border border-white/10 transition-all duration-300 hover:-translate-y-0.5 cursor-pointer">
                    <i data-lucide="send" class="w-3.5 h-3.5"></i>
                    <span>Kirim pengajuan</span>
                </button>
            </div>
        </form>

    </div>
</div>
