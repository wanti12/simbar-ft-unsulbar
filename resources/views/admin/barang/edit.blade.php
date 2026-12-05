<!-- MODAL POP-UP EDIT BARANG -->
<div id="modalEditBarang"
    class="fixed inset-0 z-[999] hidden items-center justify-center bg-gray-900/60 backdrop-blur-md p-4 overflow-y-auto">
    <div
        class="bg-white/95 backdrop-blur-xl border border-gray-200/85 rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl space-y-5 animate-in fade-in zoom-in duration-200 my-auto">

        <!-- Header Pop-up -->
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div>
                    <h2 class="text-lg font-black text-gray-900 tracking-tight">Ubah Data Barang</h2>
                </div>
            </div>
            <!-- Tombol Tutup / X -->
            <button type="button" onclick="closeModalEdit()"
                class="w-8 h-8 text-gray-400 hover:text-gray-700 rounded-full flex items-center justify-center hover:bg-gray-100 transition-colors cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Form Body dengan enctype untuk unggah file -->
        <form id="formEditBarang" action="#" method="POST" enctype="multipart/form-data"
            class="space-y-4 text-xs font-bold text-gray-800">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">

                <!-- Kolom Kiri: Form Input Data (7 Kolom) -->
                <div class="md:col-span-7 space-y-3.5">

                    <!-- 1. Kode Barang -->
                    <div class="space-y-1">
                        <label class="text-gray-900 flex items-center gap-1.5">
                            <span>Kode barang</span>
                            <i data-lucide="lock" class="w-3 h-3 text-gray-400"></i>
                        </label>
                        <input type="text" id="editKode" readonly
                            class="w-full px-3.5 py-2.5 bg-gray-100/80 border border-gray-200 rounded-xl text-gray-500 cursor-not-allowed font-medium shadow-inner">
                    </div>

                    <!-- 2. Nama Barang -->
                    <div class="space-y-1">
                        <label class="text-gray-900">Nama barang</label>
                        <input type="text" id="editNama" name="nama_barang" required
                            class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-brand-800 focus:ring-2 focus:ring-brand-800/20 shadow-sm transition-all font-medium">
                    </div>

                    <!-- 3. Lokasi Penyimpanan (BARU) -->
                    <div class="space-y-1">
                        <label class="text-gray-900">Lokasi / Ruangan</label>
                        <input type="text" id="editLokasi" name="lokasi" required
                            class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-brand-800 focus:ring-2 focus:ring-brand-800/20 shadow-sm transition-all font-medium"
                            placeholder="Contoh: Lab Komputer Lt. 2">
                    </div>

                    <!-- 4. Deskripsi -->
                    <div class="space-y-1">
                        <label class="text-gray-900">Deskripsi</label>
                        <textarea id="editDeskripsi" name="deskripsi" rows="2" required
                            class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-brand-800 focus:ring-2 focus:ring-brand-800/20 shadow-sm transition-all font-medium"
                            placeholder="Spesifikasi atau keterangan singkat..."></textarea>
                    </div>

                    <!-- 5. Kondisi -->
                    <div class="space-y-1">
                        <label class="text-gray-900">Kondisi</label>
                        <select id="editKondisi" name="kondisi"
                            onchange="sinkronStatusKondisi('editKondisi', 'editStatus')" required
                            class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl text-gray-800 focus:outline-none focus:border-brand-800 focus:ring-2 focus:ring-brand-800/20 shadow-sm transition-all cursor-pointer font-medium">
                            <option value="Baik">Baik</option>
                            <option value="Cukup">Cukup</option>
                            <option value="Perbaikan">Dalam Perbaikan</option>
                        </select>
                    </div>

                    <!-- 6. Status -->
                    <div class="space-y-1">
                        <label class="text-gray-900">Status</label>
                        <select id="editStatus" name="status" required
                            class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl text-gray-800 focus:outline-none focus:border-brand-800 focus:ring-2 focus:ring-brand-800/20 shadow-sm transition-all cursor-pointer font-medium">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Dipinjam">Dipinjam</option>
                        </select>
                    </div>

                    <!-- 7. Ganti Foto Barang (BARU) -->
                    <div class="space-y-1">
                        <label class="text-gray-900">Ganti Foto Barang (Opsional)</label>
                        <input type="file" name="gambar" accept="image/*"
                            class="w-full px-3 py-2 bg-white border border-gray-200 rounded-xl text-gray-600 file:mr-4 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-brand-800 file:text-white hover:file:bg-brand-900 cursor-pointer shadow-sm">
                    </div>

                </div>

                <!-- Kolom Kanan: Kotak QR Code (5 Kolom) -->
                <div
                    class="md:col-span-5 flex flex-col items-center justify-center p-4 bg-gradient-to-br from-gray-50 to-gray-100/80 border border-gray-200/80 rounded-2xl space-y-3">
                    <span class="text-xs font-black text-gray-800 tracking-tight self-start">QR Code</span>

                    <!-- Preview Gambar QR -->
                    <div
                        class="w-36 h-36 bg-white p-2.5 rounded-xl border border-gray-200 shadow-sm flex items-center justify-center">
                        <img id="editQrImage" src="" alt="QR Code Aset"
                            class="w-full h-full object-contain rounded-lg">
                    </div>

                    <!-- Tombol Lihat / Unduh -->
                    <button type="button"
                        onclick="openModalQr(document.getElementById('editKode').value, document.getElementById('editNama').value)"
                        class="btn-3d w-full py-2.5 bg-white hover:bg-gray-50 text-brand-800 border border-brand-800/30 rounded-xl font-bold transition-all shadow-xs flex items-center justify-center gap-2 cursor-pointer text-xs">
                        <i data-lucide="qr-code" class="w-4 h-4 shrink-0"></i>
                        <span class="leading-none">Lihat</span>
                    </button>
                </div>

            </div>

            <!-- Footer Buttons -->
            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <button type="button" onclick="closeModalEdit()"
                    class="btn-3d px-5 py-2.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 rounded-xl font-bold transition-all shadow-sm cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="btn-3d px-6 py-2.5 bg-gradient-to-r from-brand-800 to-brand-900 hover:from-brand-900 hover:to-black text-white font-black rounded-xl text-xs shadow-lg shadow-brand-800/25 transition-all cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>
