<!-- POP-UP DETAIL BARANG (FIXED ROOT OVERLAY) -->
<div id="popupDetailBarang"
    class="fixed inset-0 z-[99999] hidden bg-gray-950/80 backdrop-blur-md overflow-y-auto items-center justify-center p-4 sm:p-6">
    <div
        class="bg-gray-200 border border-gray-300/90 rounded-3xl max-w-4xl w-full p-6 sm:p-8 shadow-2xl space-y-6 my-auto max-h-[90vh] overflow-y-auto relative">

        <!-- Header Navigasi -->
        <div class="flex items-center justify-between pb-3 border-b border-gray-300">
            <div class="flex items-center gap-3.5">
                <button type="button" onclick="closeDetail()"
                    class="w-10 h-10 rounded-2xl bg-white hover:bg-gray-100 border border-gray-300/80 text-gray-800 flex items-center justify-center transition-all shadow-xs cursor-pointer shrink-0">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                </button>
                <h3 class="text-2xl font-black text-gray-900 tracking-tight">Detail Barang</h3>
            </div>
        </div>

        <!-- Layout 2 Kolom -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
            <!-- Kolom Kiri -->
            <div class="md:col-span-5 space-y-5">
                <div class="bg-white border border-gray-200 rounded-3xl p-5 shadow-sm space-y-3">
                    <h4 class="font-bold text-gray-800 text-sm text-center">Gambar</h4>
                    <div
                        class="relative w-full h-48 bg-white rounded-2xl border border-gray-200 flex items-center justify-center overflow-hidden p-3">
                        <img id="detailImage" src="{{ asset('img/proyektor.png') }}" alt="Detail Barang"
                            class="max-w-full max-h-full object-contain rounded-xl transition-transform duration-300">
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-3xl p-5 shadow-sm space-y-3">
                    <h4 class="font-bold text-gray-800 text-sm text-center">QR Code</h4>
                    <div
                        class="w-36 h-36 mx-auto bg-white p-2 rounded-2xl border border-gray-200 shadow-inner flex items-center justify-center">
                        <img id="detailQrImage" src="" alt="QR Code Barang"
                            class="w-full h-full object-contain rounded-lg">
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan -->
            <div class="md:col-span-7">
                <div class="bg-white border border-gray-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
                    <div>
                        <span id="detailStok"
                            class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 rounded-full text-xs font-bold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Tersedia
                        </span>
                    </div>

                    <div class="space-y-1">
                        <h3 id="detailNamaBarang" class="text-xl font-black text-gray-900 tracking-tight">-</h3>
                        <p class="text-xs text-gray-500">Kode barang: <span id="detailKodeBarang"
                                class="font-bold text-gray-700">-</span></p>
                    </div>

                    <div class="space-y-3 pt-3 border-t border-gray-100 text-xs">
                        <div class="grid grid-cols-3 gap-2">
                            <span class="text-gray-400 font-bold uppercase tracking-wider text-[11px]">Kondisi</span>
                            <span id="detailKondisi" class="col-span-2 font-semibold text-gray-800">-</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <span class="text-gray-400 font-bold uppercase tracking-wider text-[11px]">Lokasi
                                asal</span>
                            <span id="detailLokasi" class="col-span-2 font-semibold text-gray-800">-</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2 items-start">
                            <span class="text-gray-400 font-bold uppercase tracking-wider text-[11px]">Deskripsi</span>
                            <span id="detailDeskripsi"
                                class="col-span-2 font-medium text-gray-600 leading-relaxed">-</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
