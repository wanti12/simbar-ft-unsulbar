<!-- MODAL POP-UP TAMBAH BARANG -->
<div id="modalTambahBarang"
    class="fixed inset-0 z-[999] hidden items-center justify-center bg-gray-900/60 backdrop-blur-md p-4 overflow-y-auto">
    <div
        class="bg-white/95 backdrop-blur-xl border border-gray-200/80 rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl space-y-5 animate-in fade-in zoom-in duration-200 my-auto">

        <!-- Header Pop-up -->
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div>
                    <h2 class="text-lg font-black text-gray-900 tracking-tight">Tambah barang</h2>
                </div>
            </div>
            <!-- Tombol Tutup / X -->
            <button type="button" onclick="closeModalTambah()"
                class="w-8 h-8 text-gray-400 hover:text-gray-700 rounded-full flex items-center justify-center hover:bg-gray-100 transition-colors cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Form Body (Tambahkan enctype dan input file) -->
        <form action="{{ route('admin.barang.store') }}" method="POST" enctype="multipart/form-data"
            class="space-y-4 text-xs font-bold text-gray-800">
            @csrf

            <!-- 1. Kode Barang -->
            <div class="space-y-1.5">
                <label class="text-gray-900">Kode barang <span class="text-rose-500">*</span></label>
                <input type="text" value="Dibuat otomatis oleh sistem" readonly
                    class="w-full px-4 py-3 bg-gray-100/80 border border-gray-200 rounded-2xl text-gray-500 cursor-not-allowed font-medium shadow-inner">
            </div>

            <!-- 2. Nama Barang -->
            <div class="space-y-1.5">
                <label class="text-gray-900">Nama barang <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_barang" placeholder="Contoh: Proyektor Epson EB-X06" required
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-2xl focus:outline-none focus:border-brand-800 focus:ring-2 focus:ring-brand-800/20 shadow-sm transition-all font-medium">
            </div>

            <!-- 3. Unggah Gambar Barang (BARU) -->
            <div class="space-y-1.5">
                <label class="text-gray-900">Foto Barang</label>
                <input type="file" name="gambar" accept="image/*"
                    class="w-full px-3 py-2 bg-white border border-gray-200 rounded-2xl text-gray-600 file:mr-4 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-800 file:text-white hover:file:bg-brand-900 cursor-pointer shadow-sm">
                <span class="text-[10px] text-gray-400 font-normal">Format: JPG, PNG, WEBP (Maks. 2MB)</span>
            </div>

            <!-- 4. Deskripsi / Spesifikasi -->
            <div class="space-y-1.5">
                <label class="text-gray-900">Deskripsi <span class="text-rose-500">*</span></label>
                <textarea name="deskripsi" rows="2" placeholder="Spesifikasi atau keterangan singkat..." required
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-2xl focus:outline-none focus:border-brand-800 focus:ring-2 focus:ring-brand-800/20 shadow-sm transition-all font-medium"></textarea>
            </div>



            <!-- 5. Kondisi Barang -->
            <div class="space-y-1.5">
                <label class="text-gray-900">Kondisi <span class="text-rose-500">*</span></label>
                <select name="kondisi" id="tambahKondisi"
                    onchange="sinkronStatusKondisi('tambahKondisi', 'tambahStatus')" required
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-2xl text-gray-800 focus:outline-none focus:border-brand-800 focus:ring-2 focus:ring-brand-800/20 shadow-sm transition-all cursor-pointer font-medium">
                    <option value="Baik">Baik</option>
                    <option value="Cukup">Cukup</option>
                    <option value="Perbaikan">Dalam Perbaikan</option>
                </select>
            </div>

            <!-- 6. Status Awal -->
            <div class="space-y-1.5">
                <label class="text-gray-900">Status <span class="text-rose-500">*</span></label>
                <select name="status" id="tambahStatus" required
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-2xl text-gray-800 focus:outline-none focus:border-brand-800 focus:ring-2 focus:ring-brand-800/20 shadow-sm transition-all cursor-pointer font-medium">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Dipinjam">Dipinjam</option>
                </select>
            </div>


            <!-- Footer Buttons -->
            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <button type="button" onclick="closeModalTambah()"
                    class="btn-3d px-5 py-2.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 rounded-2xl font-bold transition-all shadow-sm cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="btn-3d px-6 py-2.5 bg-gradient-to-r from-brand-800 to-brand-900 hover:from-brand-900 hover:to-black text-white font-black rounded-2xl text-xs shadow-lg shadow-brand-800/25 transition-all cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>

    </div>
</div>
