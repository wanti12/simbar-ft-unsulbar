<!-- MODAL POP-UP DETAIL MONITORING -->
<div id="modalDetailMonitoring"
    class="fixed inset-0 z-[999] hidden items-center justify-center bg-gray-900/60 backdrop-blur-md p-4 overflow-y-auto">
    <div
        class="bg-gray-200 backdrop-blur-xl border border-gray-200/85 rounded-3xl max-w-4xl w-full p-6 sm:p-8 shadow-2xl space-y-6 animate-in fade-in zoom-in duration-200 my-auto">

        <!-- Header Pop-up -->
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h3 class="text-xl font-black text-gray-900 tracking-tight">Detail monitoring</h3>
                <p class="text-xs text-gray-500">Informasi peminjaman dan status pemantauan aset</p>
            </div>
            <!-- Tombol Tutup / X -->
            <button type="button" onclick="closeModalMonitoring()"
                class="w-8 h-8 text-gray-400 hover:text-gray-700 rounded-full flex items-center justify-center hover:bg-gray-100 transition-colors cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Banner Peringatan di Luar Card (Kondisi Khusus Terlambat / Normal) -->
        <div id="monBannerPeringatanWrapper"
            class="bg-gradient-to-r from-rose-50 to-orange-50 border border-rose-200/80 rounded-2xl p-4 shadow-sm flex items-center gap-3.5 text-rose-800">
            <div
                class="w-10 h-10 bg-rose-100 rounded-xl flex items-center justify-center shrink-0 text-rose-600 shadow-inner">
                <i data-lucide="alert-triangle" class="w-5 h-5 animate-bounce"></i>
            </div>
            <div class="text-xs">
                <span class="font-black text-sm block">Catatan Peringatan Sistem:</span>
                <span id="monPeringatanText" class="font-medium">-</span>
            </div>
        </div>

        <!-- Layout 3 Kotak (Card) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- Kotak 1: Data Peminjam -->
            <div
                class="bg-gradient-to-br from-white to-gray-50/80 p-5 rounded-2xl border border-gray-200/80 shadow-sm space-y-3 transition-all duration-300 hover:shadow-md">
                <h4 class="text-sm font-black text-gray-900 tracking-tight pb-2 border-b border-gray-100">Data Peminjam
                </h4>
                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">Nama</span>
                        <span id="monNama" class="font-bold text-gray-900 text-sm">-</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">Nim</span>
                        <span id="monNim" class="font-bold text-gray-800">-</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">Email</span>
                        <span id="monEmail" class="font-bold text-gray-800">-</span>
                    </div>
                </div>
            </div>

            <!-- Kotak 2: Data Barang -->
            <div
                class="bg-gradient-to-br from-white to-gray-50/80 p-5 rounded-2xl border border-gray-200/80 shadow-sm space-y-3 transition-all duration-300 hover:shadow-md">
                <h4 class="text-sm font-black text-gray-900 tracking-tight pb-2 border-b border-gray-100">Data Barang
                </h4>
                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">Nama & Kode Barang</span>
                        <span id="monBarang" class="font-bold text-gray-900 text-sm">-</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">Kondisi Aset</span>
                        <span id="monKondisi" class="font-bold text-brand-800">-</span>
                    </div>
                </div>
            </div>

            <!-- Kotak 3: Data Pengajuan & Monitoring -->
            <div
                class="bg-gradient-to-br from-white to-gray-50/80 p-5 rounded-2xl border border-gray-200/80 shadow-sm space-y-3 transition-all duration-300 hover:shadow-md">
                <h4 class="text-sm font-black text-gray-900 tracking-tight pb-2 border-b border-gray-100">Data
                    Peminjaman</h4>
                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">Waktu Pinjam</span>
                        <span id="monMulai" class="font-bold text-gray-800">-</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">Batas Kembali</span>
                        <span id="monKembali" class="font-bold text-gray-800">-</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px]">Keperluan</span>
                        <span id="monKeperluan" class="font-bold text-gray-800">-</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-medium block text-[11px] mb-1">Status Sistem</span>
                        <span id="monStatusBadge"
                            class="inline-flex items-center gap-1.5 bg-blue-100/80 text-blue-700 border border-blue-300/60 px-3 py-0.5 rounded-full text-[11px] font-bold shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                            <span id="monStatusText">Berjalan</span>
                        </span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Footer Aksi (Tombol Konfirmasi Pengembalian & Kembali) -->
        <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
            <button type="button" onclick="closeModalMonitoring()"
                class="btn-3d px-6 py-2.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 rounded-xl font-bold transition-all shadow-sm cursor-pointer text-xs">
                Kembali
            </button>

            <form id="formKonfirmasiKembali" action="" method="POST"
                onsubmit="return confirm('Konfirmasi bahwa barang ini sudah dikembalikan?')">
                @csrf
                <button type="submit"
                    class="btn-3d px-6 py-2.5 bg-gradient-to-r from-emerald-700 to-emerald-900 hover:from-emerald-800 hover:to-black text-white font-black rounded-xl text-xs shadow-lg shadow-emerald-800/25 transition-all cursor-pointer">
                    Konfirmasi Pengembalian
                </button>
            </form>
        </div>

    </div>
</div>
