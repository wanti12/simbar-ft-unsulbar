<!-- MODAL POP-UP TAMBAH PENGGUNA -->
<div id="modalTambahPengguna"
    class="fixed inset-0 z-[999] hidden items-center justify-center bg-gray-900/60 backdrop-blur-md p-4 overflow-y-auto">
    <div
        class="bg-white/95 backdrop-blur-xl border border-gray-200/85 rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl space-y-5 animate-in fade-in zoom-in duration-200 my-auto">

        <!-- Header Pop-up -->
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h3 class="text-lg font-black text-gray-900 tracking-tight">Tambah Pengguna</h3>
                <p class="text-xs text-gray-500">Buat akun baru dan tentukan hak aksesnya.</p>
            </div>
            <!-- Tombol Tutup / X -->
            <button type="button" onclick="closeModalTambahPengguna()"
                class="w-8 h-8 text-gray-400 hover:text-gray-700 rounded-full flex items-center justify-center hover:bg-gray-100 transition-colors cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Form Input dengan Atribut required -->
        <form action="{{ route('superadmin.users.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <!-- Nama Lengkap -->
            <div class="space-y-1.5">
                <label class="font-bold text-gray-700 block">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" name="name" placeholder="Nama pengguna" required
                    class="w-full px-3.5 py-2.5 bg-gray-200 border border-gray-200 rounded-xl text-xs font-medium focus:outline-none focus:border-brand-800 transition-all shadow-inner">
            </div>

            <!-- Email -->
            <div class="space-y-1.5">
                <label class="font-bold text-gray-700 block">Email <span class="text-rose-500">*</span></label>
                <input type="email" name="email" placeholder="nama@gmail.com" required
                    class="w-full px-3.5 py-2.5 bg-gray-200 border border-gray-200 rounded-xl text-xs font-medium focus:outline-none focus:border-brand-800 transition-all shadow-inner">
            </div>

            <!-- Role / Hak Akses -->
            <div class="space-y-1.5">
                <label class="font-bold text-gray-700 block">Role/Hak akses <span class="text-rose-500">*</span></label>
                <select name="role" required
                    class="w-full px-3.5 py-2.5 bg-gray-200 border border-gray-200 rounded-xl text-xs font-medium focus:outline-none focus:border-brand-800 transition-all shadow-inner">
                    <option value="" disabled selected>Pilih hak akses</option>
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="admin">Admin / Staff</option>
                    <option value="super_admin">Super Admin</option>
                </select>
            </div>

            <!-- NIM -->
            <div class="space-y-1.5">
                <label class="font-bold text-gray-700 block">Nim</label>
                <input type="text" name="nim" placeholder="D0223xxx"
                    class="w-full px-3.5 py-2.5 bg-gray-200 border border-gray-200 rounded-xl text-xs font-medium focus:outline-none focus:border-brand-800 transition-all shadow-inner">
                <span class="text-[11px] text-gray-400 font-medium block">Wajib untuk Mahasiswa.</span>
            </div>

            <!-- Password -->
            <div class="space-y-1.5">
                <label class="font-bold text-gray-700 block">Password <span class="text-rose-500">*</span></label>
                <input type="password" name="password" placeholder="••••••••" required
                    class="w-full px-3.5 py-2.5 bg-gray-200 border border-gray-200 rounded-xl text-xs font-medium focus:outline-none focus:border-brand-800 transition-all shadow-inner">
            </div>

            <!-- Footer Tombol Aksi -->
            <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-3">
                <button type="button" onclick="closeModalTambahPengguna()"
                    class="btn-3d px-5 py-2.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 rounded-xl font-bold transition-all shadow-sm cursor-pointer text-xs">
                    Batal
                </button>
                <button type="submit"
                    class="btn-3d px-6 py-2.5 bg-gradient-to-r from-brand-800 to-brand-900 hover:from-brand-900 hover:to-black text-white font-black rounded-xl transition-all shadow-md shadow-brand-800/25 cursor-pointer text-xs">
                    Simpan
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    function openModalTambahPengguna() {
        const modal = document.getElementById('modalTambahPengguna');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeModalTambahPengguna() {
        const modal = document.getElementById('modalTambahPengguna');
        if (modal) {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    }
</script>
