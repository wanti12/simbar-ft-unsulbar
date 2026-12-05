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
                Sistem akan memeriksa jadwal secara otomatis. Rentang jam yang sudah di-ACC tidak bisa dipakai, namun Anda tetap bisa mengajukan di luar jam tersebut.
            </p>
        </div>

        <!-- Form Body -->
        <form id="formPengajuanPinjam" action="{{ route('mahasiswa.peminjaman.store') }}" method="POST"
            onsubmit="return validateFormPinjam(event)" class="space-y-4 text-xs">
            @csrf

            <!-- 1. Select Barang (Dinamis dari Database) -->
            <div class="space-y-1.5">
                <label class="font-bold text-gray-800 flex items-center gap-1.5">
                    <i data-lucide="box" class="w-3.5 h-3.5 text-brand-800"></i>
                    <span>Barang</span>
                </label>
                <div class="relative">
                    <select id="selectBarangPinjam" name="barang_id" onchange="handleBarangPinjamChange()" required
                        class="w-full px-3.5 py-2.5 bg-gray-50/80 border border-gray-200 rounded-xl text-xs font-bold text-gray-800 focus:outline-none focus:border-brand-800 focus:bg-white transition-all shadow-sm appearance-none cursor-pointer">
                        @foreach ($barangs ?? collect() as $item)
                            @if ($item->kondisi !== 'Perbaikan')
                                <option value="{{ $item->id }}">
                                    {{ $item->nama_barang }} ({{ $item->kode_barang }}) - {{ $item->status }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                    <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                    </span>
                </div>
            </div>

            <!-- Daftar Jam Yang Sudah Di-ACC / Terpakai -->
            <div id="jadwalTerpakaiBox" class="bg-amber-50/80 border border-amber-200/80 p-3.5 rounded-2xl space-y-2">
                <div class="flex items-center gap-1.5 font-bold text-amber-900">
                    <i data-lucide="calendar-x" class="w-4 h-4 text-amber-600 shrink-0"></i>
                    <span>Jam yang Sudah Di-ACC / Terpakai (Tidak Bisa Dipilih):</span>
                </div>
                <ul id="daftarJadwalTerpakai" class="space-y-1 text-[11px] text-amber-800 pl-5 list-disc">
                    <li>Memuat jadwal...</li>
                </ul>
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

            <!-- Alert Pesan Error Tanggal / Bentrok -->
            <div id="errorDateAlert"
                class="hidden bg-rose-50 border border-rose-200/80 text-rose-700 p-3 rounded-xl text-[11px] font-bold items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                <span id="errorDateText">Waktu pengembalian tidak boleh lebih awal atau sama dengan waktu mulai!</span>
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
                <button type="submit" id="btnSubmitPinjam"
                    class="btn-3d px-6 py-2.5 bg-gradient-to-r from-brand-800 to-brand-900 hover:from-brand-900 hover:to-black text-white font-black rounded-xl text-xs shadow-lg shadow-brand-800/25 flex items-center gap-2 border border-white/10 transition-all duration-300 hover:-translate-y-0.5 cursor-pointer">
                    <i data-lucide="send" class="w-3.5 h-3.5"></i>
                    <span>Kirim pengajuan</span>
                </button>
            </div>
        </form>

    </div>
</div>

@php
    // Ambil peminjaman yang sudah di-ACC / sedang dipinjam per barang_id
    $jadwalTerpakaiPerBarang = \App\Models\Peminjaman::query()
        ->whereIn('status', ['ACC', 'Disetujui', 'Dipinjam', 'Terlambat'])
        ->orderBy('waktu_mulai')
        ->get()
        ->groupBy('barang_id')
        ->map(function ($items) {
            return $items->map(function ($p) {
                return [
                    'start' => \Carbon\Carbon::parse($p->waktu_mulai)->format('Y-m-d\TH:i'),
                    'end' => \Carbon\Carbon::parse($p->batas_pengembalian)->format('Y-m-d\TH:i'),
                    'label' => \Carbon\Carbon::parse($p->waktu_mulai)->format('d M Y H:i') . ' s/d ' . \Carbon\Carbon::parse($p->batas_pengembalian)->format('d M Y H:i'),
                    'status' => $p->status,
                ];
            })->values();
        });
@endphp

<script>
const jadwalTerpakaiPerBarang = @json($jadwalTerpakaiPerBarang);

function getJadwalAktifBarang() {
    const select = document.getElementById('selectBarangPinjam');
    if (!select) return [];
    const barangId = String(select.value || '');
    return jadwalTerpakaiPerBarang[barangId] || [];
}

function renderDaftarJadwalTerpakai() {
    const listEl = document.getElementById('daftarJadwalTerpakai');
    if (!listEl) return;

    const slots = getJadwalAktifBarang();
    if (!slots.length) {
        listEl.innerHTML = '<li class="text-emerald-700 font-medium">Belum ada jadwal yang di-ACC untuk barang ini. Semua jam tersedia.</li>';
        return;
    }

    listEl.innerHTML = slots.map(slot =>
        `<li><span class="font-bold">${slot.label}</span> <span class="text-[10px] uppercase font-semibold">(${slot.status})</span></li>`
    ).join('');
}

function cariBentrokJadwal(mulaiVal, kembaliVal) {
    if (!mulaiVal) return null;
    const startMs = new Date(mulaiVal).getTime();
    const endMs = kembaliVal ? new Date(kembaliVal).getTime() : null;
    if (Number.isNaN(startMs)) return null;

    const slots = getJadwalAktifBarang();
    for (const slot of slots) {
        const slotStart = new Date(slot.start).getTime();
        const slotEnd = new Date(slot.end).getTime();

        // Jika baru mengisi waktu_mulai, cek apakah jatuh di dalam rentang terpakai
        if (!kembaliVal || Number.isNaN(endMs)) {
            if (startMs >= slotStart && startMs < slotEnd) {
                return slot;
            }
        } else {
            // Cek irisan rentang [startMs, endMs) dengan [slotStart, slotEnd)
            if (startMs < slotEnd && endMs > slotStart) {
                return slot;
            }
        }
    }
    return null;
}

function showPinjamError(message) {
    const alertBox = document.getElementById('errorDateAlert');
    const textEl = document.getElementById('errorDateText');
    const btnSubmit = document.getElementById('btnSubmitPinjam');
    if (textEl) textEl.textContent = message;
    if (alertBox) {
        alertBox.classList.remove('hidden');
        alertBox.classList.add('flex');
    }
    if (btnSubmit) {
        btnSubmit.disabled = true;
        btnSubmit.classList.add('opacity-50', 'cursor-not-allowed');
    }
}

function clearPinjamError() {
    const alertBox = document.getElementById('errorDateAlert');
    const btnSubmit = document.getElementById('btnSubmitPinjam');
    if (alertBox) {
        alertBox.classList.add('hidden');
        alertBox.classList.remove('flex');
    }
    if (btnSubmit) {
        btnSubmit.disabled = false;
        btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
    }
}

function cekValidasiRentangWaktu() {
    const mulaiEl = document.getElementById('waktuMulai');
    const kembaliEl = document.getElementById('waktuKembali');
    if (!mulaiEl || !kembaliEl) return true;

    const mulaiVal = mulaiEl.value;
    const kembaliVal = kembaliEl.value;

    if (mulaiVal && kembaliVal) {
        const startMs = new Date(mulaiVal).getTime();
        const endMs = new Date(kembaliVal).getTime();
        if (endMs <= startMs) {
            showPinjamError('Waktu pengembalian tidak boleh lebih awal atau sama dengan waktu mulai!');
            return false;
        }
    }

    const bentrok = cariBentrokJadwal(mulaiVal, kembaliVal);
    if (bentrok) {
        showPinjamError(`Jam bentrok dengan jadwal yang sudah di-ACC (${bentrok.label}). Silakan pilih jam di luar rentang tersebut.`);
        return false;
    }

    clearPinjamError();
    return true;
}

function handleBarangPinjamChange() {
    renderDaftarJadwalTerpakai();
    cekValidasiRentangWaktu();
}

function handleWaktuMulaiChange() {
    const mulaiEl = document.getElementById('waktuMulai');
    const kembaliEl = document.getElementById('waktuKembali');
    if (mulaiEl && kembaliEl && mulaiEl.value) {
        kembaliEl.min = mulaiEl.value;
    }
    cekValidasiRentangWaktu();
}

function handleWaktuKembaliChange() {
    cekValidasiRentangWaktu();
}

function validateFormPinjam(event) {
    const valid = cekValidasiRentangWaktu();
    if (!valid && event) {
        event.preventDefault();
    }
    return valid;
}

document.addEventListener('DOMContentLoaded', function () {
    renderDaftarJadwalTerpakai();
});
</script>