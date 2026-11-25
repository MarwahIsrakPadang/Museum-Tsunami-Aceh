<template>
    <AdminLayout>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Kelola Pengunjung & Penautan Gelang</h1>
                <p class="text-sm text-slate-500">Daftarkan pengunjung loket dan tautkan dengan gelang NFC siap pakai.</p>
            </div>
        </div>

        <!-- 4 Kartu Ringkasan -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-2xl p-4 border border-slate-200">
                <div class="text-xs font-semibold text-slate-500 uppercase">Total Pengunjung</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ ringkasan.total_pengunjung }}</div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-emerald-200">
                <div class="text-xs font-semibold text-emerald-700 uppercase">Sedang Berkunjung</div>
                <div class="text-2xl font-extrabold text-emerald-700 mt-1">{{ ringkasan.sedang_berkunjung }}</div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200">
                <div class="text-xs font-semibold text-slate-500 uppercase">Selesai Kunjungan</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ ringkasan.selesai_kunjungan }}</div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-amber-200">
                <div class="text-xs font-semibold text-amber-700 uppercase">Menunggu Gelang</div>
                <div class="text-2xl font-extrabold text-amber-700 mt-1">{{ ringkasan.menunggu_gelang }}</div>
            </div>
        </div>

        <div v-if="alert.message" :class="alert.type === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800'" class="mb-4 p-3.5 rounded-xl border text-sm font-medium">
            {{ alert.message }}
        </div>

        <!-- Filter & Tabel Pengunjung -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
            <div class="p-4 border-b border-slate-100 flex flex-wrap gap-3">
                <input
                    v-model="filters.q"
                    @input="loadPengunjung"
                    type="text"
                    placeholder="Cari nama, asal, instansi..."
                    class="flex-1 min-w-[200px] rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"
                />
                <select v-model="filters.status" @change="loadPengunjung" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua Status</option>
                    <option value="menunggu_gelang">Menunggu Gelang</option>
                    <option value="terdaftar">Terdaftar (Siap Check-in)</option>
                    <option value="sedang_berkunjung">Sedang Berkunjung</option>
                    <option value="selesai">Selesai</option>
                </select>
                <select v-model="filters.kategori" @change="loadPengunjung" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua Kategori</option>
                    <option value="Domestik">Domestik</option>
                    <option value="Mancanegara">Mancanegara</option>
                    <option value="Pelajar/Mahasiswa">Pelajar/Mahasiswa</option>
                    <option value="Rombongan">Rombongan</option>
                </select>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Nama Pengunjung</th>
                            <th class="px-4 py-3">Asal & Kategori</th>
                            <th class="px-4 py-3">Nomor ID / Gelang</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="p in items" :key="p.id_pengunjung" class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ p.nama }}</div>
                                <div class="text-xs text-slate-500">{{ p.instansi || p.no_telepon || '-' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-xs font-medium text-slate-800">{{ p.asal_daerah }}</div>
                                <div class="text-[11px] text-slate-500">{{ p.kategori }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <template v-if="p.kunjungan_terbaru">
                                    <span class="font-mono font-bold text-slate-900">#{{ p.kunjungan_terbaru.nomor_id }}</span>
                                    <span class="text-xs text-slate-500 ml-1">({{ p.kunjungan_terbaru.gelang_nfc?.kode_gelang || p.kunjungan_terbaru.gelang_nfc?.uid }})</span>
                                </template>
                                <span v-else class="text-xs text-amber-600 font-medium">Belum ditautkan</span>
                            </td>
                            <td class="px-4 py-3">
                                <span v-if="!p.kunjungan_terbaru" class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">Menunggu Gelang</span>
                                <span v-else-if="p.kunjungan_terbaru.status === 'terdaftar'" class="px-2.5 py-1 rounded-full bg-sky-100 text-sky-800 text-[11px] font-bold">Terdaftar</span>
                                <span v-else-if="p.kunjungan_terbaru.status === 'sedang_berkunjung'" class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">Aktif</span>
                                <span v-else class="px-2.5 py-1 rounded-full bg-slate-200 text-slate-700 text-[11px] font-bold">Selesai</span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <button
                                    @click="openPairModal(p)"
                                    class="px-3 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold transition cursor-pointer"
                                >
                                    Tautkan
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Form Tambah Pengunjung Loket -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Tambah Pengunjung Loket</h2>
            <form @submit.prevent="submitLoket" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                    <input v-model="form.nama" type="text" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Asal Daerah / Negara *</label>
                    <input v-model="form.asal_daerah" type="text" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                    <select v-model="form.kategori" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="Domestik">Domestik</option>
                        <option value="Mancanegara">Mancanegara</option>
                        <option value="Pelajar/Mahasiswa">Pelajar/Mahasiswa</option>
                        <option value="Rombongan">Rombongan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Instansi / Sekolah</label>
                    <input v-model="form.instansi" type="text" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">No. Telepon</label>
                    <input v-model="form.no_telepon" type="text" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Gelang Diberikan (Siap Pakai)</label>
                    <select v-model="form.id_gelang" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="">-- Tautkan Nanti --</option>
                        <option v-for="g in readyGelang" :key="g.id_gelang" :value="g.id_gelang">
                            {{ g.kode_gelang || 'Tanpa Kode' }} — {{ g.uid }}
                        </option>
                    </select>
                </div>
                <div class="sm:col-span-2 lg:col-span-3 flex justify-end">
                    <button type="submit" :disabled="saving" class="px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold cursor-pointer">
                        {{ saving ? 'Menyimpan...' : 'Simpan Pengunjung' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Modal Tautkan Gelang -->
        <div v-if="pairTarget" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
                <h3 class="text-lg font-bold text-slate-900">Tautkan Gelang NFC</h3>
                <p class="text-xs text-slate-500 mt-1">Pengunjung: <strong class="text-slate-800">{{ pairTarget.nama }}</strong></p>

                <div class="mt-4 space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Gelang Siap Pakai</label>
                        <select v-model="selectedGelangId" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                            <option value="">-- Pilih Gelang --</option>
                            <option v-for="g in readyGelang" :key="g.id_gelang" :value="g.id_gelang">
                                {{ g.kode_gelang || 'Tanpa Kode' }} ({{ g.uid }})
                            </option>
                        </select>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <button @click="pairTarget = null" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold cursor-pointer">Batal</button>
                    <button @click="confirmPair" :disabled="!selectedGelangId || pairing" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 disabled:opacity-50 text-white text-xs font-semibold cursor-pointer">
                        {{ pairing ? 'Menautkan...' : 'Konfirmasi Tautkan' }}
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/lib/api';
import AdminLayout from '@/components/AdminLayout.vue';

const ringkasan = ref({ total_pengunjung: 0, sedang_berkunjung: 0, selesai_kunjungan: 0, menunggu_gelang: 0 });
const items = ref([]);
const readyGelang = ref([]);
const filters = ref({ q: '', status: '', kategori: '' });
const alert = ref({ type: '', message: '' });

const form = ref({ nama: '', asal_daerah: '', kategori: 'Domestik', instansi: '', no_telepon: '', id_gelang: '' });
const saving = ref(false);

const pairTarget = ref(null);
const selectedGelangId = ref('');
const pairing = ref(false);

const loadPengunjung = async () => {
    const { data } = await api.get('/admin/pengunjung', { params: filters.value });
    ringkasan.value = data.data.ringkasan;
    items.value = data.data.items;
};

const loadReadyGelang = async () => {
    const { data } = await api.get('/admin/gelang', { params: { status: 'siap_pakai' } });
    readyGelang.value = data.data.items.filter((g) => g.kondisi === 'baik');
};

const submitLoket = async () => {
    saving.value = true;
    alert.value = { type: '', message: '' };
    try {
        const payload = { ...form.value };
        if (!payload.id_gelang) delete payload.id_gelang;
        const { data } = await api.post('/admin/pengunjung', payload);
        alert.value = { type: 'success', message: data.message };
        form.value = { nama: '', asal_daerah: '', kategori: 'Domestik', instansi: '', no_telepon: '', id_gelang: '' };
        await Promise.all([loadPengunjung(), loadReadyGelang()]);
    } catch (err) {
        alert.value = { type: 'error', message: err.response?.data?.message || 'Gagal menyimpan pengunjung.' };
    } finally {
        saving.value = false;
    }
};

const openPairModal = (pengunjung) => {
    pairTarget.value = pengunjung;
    selectedGelangId.value = '';
};

const confirmPair = async () => {
    pairing.value = true;
    alert.value = { type: '', message: '' };
    try {
        const { data } = await api.post('/admin/kunjungan/tautkan', {
            id_pengunjung: pairTarget.value.id_pengunjung,
            id_gelang: selectedGelangId.value,
        });
        alert.value = { type: 'success', message: data.message };
        pairTarget.value = null;
        await Promise.all([loadPengunjung(), loadReadyGelang()]);
    } catch (err) {
        alert.value = { type: 'error', message: err.response?.data?.message || 'Gagal menautkan gelang.' };
    } finally {
        pairing.value = false;
    }
};

onMounted(() => {
    loadPengunjung();
    loadReadyGelang();
});
</script>
