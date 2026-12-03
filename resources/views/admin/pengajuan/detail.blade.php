<!-- MODAL POP-UP DETAIL PENGAJUAN -->
<div id="modalDetailPengajuan" class="fixed inset-0 z-[999] hidden items-center justify-center bg-gray-900/60 backdrop-blur-md p-4 overflow-y-auto">
    <div class="bg-gray-200 border border-gray-100 rounded-3xl max-w-4xl w-full p-6 sm:p-8 shadow-2xl space-y-6 animate-in fade-in zoom-in duration-200 my-auto">
        
        <!-- Header Pop-up -->
        <div class="flex items-center justify-between pb-3 border-b border-gray-300">
            <div>
                <h3 class="text-xl font-black text-gray-900 tracking-tight">Detail pengajuan</h3>
                <p class="text-xs text-gray-600">Validasi dan informasi lengkap peminjaman alat</p>
            </div>
            <button type="button" onclick="closeModalDetail()" class="w-8 h-8 text-gray-500 hover:text-gray-900 rounded-full flex items-center justify-center hover:bg-gray-300 transition-colors cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Layout 3 Kotak (Card) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            
            <!-- Kotak 1: Data Peminjam -->
            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-3">
                <h4 class="text-sm font-black text-gray-900 tracking-tight pb-2 border-b border-gray-100">Data Peminjam</h4>
                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">Nama</span>
                        <span id="detNama" class="font-bold text-gray-900 text-sm">-</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">NIM</span>
                        <span id="detNim" class="font-bold text-gray-800">-</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">Email</span>
                        <span id="detEmail" class="font-bold text-gray-800">-</span>
                    </div>
                </div>
            </div>

            <!-- Kotak 2: Data Barang -->
            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-3">
                <h4 class="text-sm font-black text-gray-900 tracking-tight pb-2 border-b border-gray-100">Data Barang</h4>
                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">Nama Barang</span>
                        <span id="detBarang" class="font-bold text-gray-900 text-sm">-</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">Status Jadwal</span>
                        <span id="detStatusBentrok" class="font-bold text-brand-800">-</span>
                    </div>
                </div>
            </div>

            <!-- Kotak 3: Data Pengajuan -->
            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-3">
                <h4 class="text-sm font-black text-gray-900 tracking-tight pb-2 border-b border-gray-100">Data Pengajuan</h4>
                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">Mulai</span>
                        <span id="detMulai" class="font-bold text-gray-800">-</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">Batas kembali</span>
                        <span id="detSelesai" class="font-bold text-gray-800">-</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">Keperluan</span>
                        <span id="detKeperluan" class="font-bold text-gray-800">-</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px] mb-1">Status</span>
                        <span class="inline-flex items-center gap-1.5 bg-blue-100/80 text-blue-700 border border-blue-300/60 px-3 py-0.5 rounded-full text-[11px] font-bold shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                            Diajukan
                        </span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Form Alasan Penolakan (Muncul saat tombol Tolak diklik) -->
        <div id="boxAlasanTolak" class="hidden bg-rose-50 border border-rose-200 rounded-2xl p-4 space-y-3">
            <form id="formTolakPengajuan" action="" method="POST" class="space-y-3">
                @csrf
                <div class="space-y-1">
                    <label for="alasanPenolakanInput" class="block text-xs font-black text-rose-900">
                        Alasan Penolakan <span class="text-rose-600">*</span>
                    </label>
                    <textarea id="alasanPenolakanInput" name="alasan_penolakan" rows="2" required
                        placeholder="Contoh: Barang sedang digunakan kegiatan fakultas atau jadwal bentrok..."
                        class="w-full px-3.5 py-2 bg-white border border-rose-200 rounded-xl text-xs font-medium text-gray-800 focus:outline-none focus:border-rose-500"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" onclick="toggleAlasanTolak(false)"
                        class="px-4 py-2 bg-white hover:bg-gray-100 text-gray-700 border border-gray-200 rounded-xl font-bold text-xs cursor-pointer">
                        Batal Tolak
                    </button>
                    <button type="submit"
                        class="btn-3d px-5 py-2 bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-700 hover:to-rose-800 text-white font-black rounded-xl text-xs shadow-md cursor-pointer">
                        Konfirmasi Tolak
                    </button>
                </div>
            </form>
        </div>

        <!-- Footer Aksi -->
        <div class="pt-4 border-t border-gray-300 flex flex-wrap items-center justify-end gap-3">
            <form id="formSetujuiPengajuan" action="" method="POST">
                @csrf
                <button type="submit" class="btn-3d px-6 py-2.5 bg-gradient-to-r from-emerald-700 to-emerald-900 hover:from-emerald-800 hover:to-black text-white font-black rounded-xl text-xs shadow-lg shadow-emerald-800/25 transition-all cursor-pointer">
                    Setujui
                </button>
            </form>

            <button type="button" onclick="toggleAlasanTolak(true)" class="btn-3d px-6 py-2.5 bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-700 hover:to-rose-800 text-white font-black rounded-xl text-xs shadow-lg shadow-rose-600/25 transition-all cursor-pointer">
                Tolak
            </button>

            <button type="button" onclick="closeModalDetail()" class="btn-3d px-6 py-2.5 bg-white hover:bg-gray-100 text-gray-700 border border-gray-300 rounded-xl font-bold transition-all shadow-sm cursor-pointer text-xs">
                Kembali
            </button>
        </div>

    </div>
</div>