<!-- MODAL POP-UP QR CODE BARANG -->
<div id="modalQrBarang" class="fixed inset-0 z-[999] hidden items-center justify-center bg-gray-900/60 backdrop-blur-md p-4 overflow-y-auto print:static print:bg-white print:p-0 print:overflow-visible">
    <div id="qrPrintCard" class="bg-white/95 backdrop-blur-xl border border-gray-200/85 rounded-3xl max-w-xl w-full p-6 sm:p-7 shadow-2xl space-y-5 animate-in fade-in zoom-in duration-200 my-auto print:shadow-none print:border-0 print:rounded-none print:p-4 print:max-w-none print:w-auto">
        
        <!-- Header Info (Disembunyikan saat cetak) -->
        <div class="flex items-center justify-between pb-3 border-b border-gray-100 print:hidden">
            <div>
                <h3 class="text-lg font-black text-gray-900 tracking-tight">QR Code Barang</h3>
                <p class="text-xs text-gray-500">Unduh atau cetak, lalu tempel pada bodi fisik barang.</p>
            </div>
            <!-- Tombol Tutup / X -->
            <button type="button" onclick="closeModalQr()" class="w-8 h-8 text-gray-400 hover:text-gray-700 rounded-full flex items-center justify-center hover:bg-gray-100 transition-colors cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Layout Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-5 items-center print:block">
            
            <!-- Kolom Kiri: Box Label QR & Identitas (Ini saja yang tercetak) -->
            <div id="qrLabelArea" class="sm:col-span-6 bg-gradient-to-br from-gray-50 to-gray-100/80 p-4 rounded-2xl border border-gray-200/80 flex flex-col items-center text-center space-y-3 shadow-inner print:bg-white print:border print:border-gray-400 print:rounded-xl print:p-4 print:shadow-none print:w-56 print:mx-auto">
                <!-- Gambar QR Code Dinamis -->
                <div class="w-36 h-36 bg-white p-2.5 rounded-xl border border-gray-200 shadow-sm flex items-center justify-center print:border-0 print:shadow-none print:p-1">
                    <img id="qrImageElement" src="" alt="QR Code Barang" class="w-full h-full object-contain rounded-lg">
                </div>

                <!-- Nama & Kode Barang -->
                <div class="space-y-0.5 w-full overflow-hidden">
                    <h4 id="qrNamaBarang" class="text-xs font-black text-gray-900 truncate print:whitespace-normal print:text-sm">-</h4>
                    <p class="text-[11px] font-bold text-gray-500 print:text-gray-800 print:text-xs">Kode: <span id="qrKodeBarang" class="text-brand-800 print:text-black">-</span></p>
                </div>
            </div>

            <!-- Kolom Kanan: Tombol Aksi (Disembunyikan saat cetak) -->
            <div class="sm:col-span-6 space-y-2.5 print:hidden">
                
                <!-- Tombol Unduh QR Code -->
                <a id="downloadQrBtn" href="#" download="QRCode-Barang.png" target="_blank" class="btn-3d w-full py-3 bg-gradient-to-r from-brand-800 to-brand-900 hover:from-brand-900 hover:to-black text-white font-black rounded-xl text-xs shadow-lg shadow-brand-800/25 flex items-center justify-center gap-2 transition-all cursor-pointer">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    <span>Unduh PNG</span>
                </a>

                <!-- Tombol Cetak Label -->
                <button type="button" onclick="window.print()" class="btn-3d w-full py-2.5 bg-white hover:bg-gray-50 text-brand-800 border border-brand-800/30 font-bold rounded-xl text-xs shadow-sm flex items-center justify-center gap-2 transition-all cursor-pointer">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak Label</span>
                </button>

                <!-- Tombol Kembali / Tutup -->
                <button type="button" onclick="closeModalQr()" class="btn-3d w-full py-2.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 font-bold rounded-xl text-xs shadow-sm flex items-center justify-center gap-2 transition-all cursor-pointer">
                    <span>Kembali</span>
                </button>

            </div>

        </div>

    </div>
</div>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #qrLabelArea, #qrLabelArea * {
            visibility: visible;
        }
        #qrLabelArea {
            position: fixed;
            left: 50%;
            top: 40px;
            transform: translateX(-50%);
        }
    }
</style>