<template>
    <AdminLayout>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Inventaris Gelang NFC</h1>
            <p class="text-sm text-slate-500">Kelola stok gelang NFC NTAG215, kondisi fisik, dan registrasi tag baru.</p>
        </div>

        <!-- 4 Kartu Ringkasan Stok -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
            <div class="bg-white rounded-2xl p-4 border border-slate-200">
                <div class="text-xs font-semibold text-slate-500 uppercase">Total Gelang</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ ringkasan.total }}</div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-sky-200">
                <div class="text-xs font-semibold text-sky-700 uppercase">Terpakai (Aktif)</div>
                <div class="text-2xl font-extrabold text-sky-700 mt-1">{{ ringkasan.digunakan }}</div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-emerald-200">
                <div class="text-xs font-semibold text-emerald-700 uppercase">Siap di Loket</div>
                <div class="text-2xl font-extrabold text-emerald-700 mt-1">{{ ringkasan.siap_pakai }}</div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-rose-200">
                <div class="text-xs font-semibold text-rose-700 uppercase">Rusak / Nonaktif</div>
                <div class="text-2xl font-extrabold text-rose-700 mt-1">{{ ringkasan.rusak_nonaktif }}</div>
            </div>
        </div>

        <!-- Banner Kebijakan Gelang -->
        <div class="mb-6 p-4 rounded-2xl bg-slate-900 text-slate-200 text-xs sm:text-sm flex flex-wrap gap-3 items-center justify-between">
            <div class="font-semibold text-teal-300">Kebijakan Gelang NFC Museum Tsunami Aceh:</div>
            <div class="flex flex-wrap gap-2">
                <span class="px-2.5 py-1 rounded-lg bg-white/10">1 Gelang = 1 Kunjungan</span>
                <span class="px-2.5 py-1 rounded-lg bg-white/10">Nomor ID Reset Harian (001)</span>
                <span class="px-2.5 py-1 rounded-lg bg-white/10">Gelang Sekali Pakai (Dibawa Pulang)</span>
            </div>
        </div>

        <div v-if="alert.message" :class="alert.type === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800'" class="mb-4 p-3.5 rounded-xl border text-sm font-medium">
            {{ alert.message }}
        </div>

        <!-- Form Daftarkan Gelang NFC Baru -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <h2 class="text-lg font-bold text-slate-900">Daftarkan Gelang NFC Baru</h2>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-lg" :class="nfc.isSupported ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'">
                    Sensor NFC: {{ nfc.sensorStatus }}
                </span>
            </div>

            <form @submit.prevent="submitGelang" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Gelang</label>
                    <input v-model="form.kode_gelang" type="text" placeholder="Mis. GLG-009" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">UID Chip NFC *</label>
                    <div class="flex gap-2">
                        <input v-model="form.uid" type="text" required placeholder="04:A1:B2:C3:D4:E5:80" class="flex-1 rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono uppercase" />
                        <button
                            type="button"
                            @click="tapNfcForUid"
                            class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold cursor-pointer whitespace-nowrap"
                        >
                            {{ nfc.isScanning ? 'Menempel...' : 'Tap NFC' }}
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe Chip *</label>
                    <input v-model="form.tipe" type="text" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan</label>
                    <input v-model="form.keterangan" type="text" placeholder="Catatan opsional" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
                </div>
                <div class="flex items-end">
                    <button type="submit" :disabled="saving" class="w-full py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold cursor-pointer">
                        {{ saving ? 'Menyimpan...' : 'Simpan Gelang' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabel Inventaris Gelang -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">UID Chip NFC</th>
                            <th class="px-4 py-3">Tipe</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Kondisi</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="g in items" :key="g.id_gelang" class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ g.kode_gelang || '-' }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-700">{{ g.uid }}</td>
                            <td class="px-4 py-3 text-xs">{{ g.tipe }}</td>
                            <td class="px-4 py-3">
                                <span :class="statusClass(g.status)" class="px-2.5 py-1 rounded-full text-[11px] font-bold">
                                    {{ g.status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span :class="g.kondisi === 'baik' ? 'text-emerald-700' : 'text-rose-700'" class="text-xs font-bold uppercase">
                                    {{ g.kondisi }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <button
                                    v-if="g.status !== 'digunakan'"
                                    @click="toggleKondisi(g)"
                                    class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer"
                                >
                                    {{ g.kondisi === 'baik' ? 'Tandai Rusak' : 'Set Baik' }}
                                </button>
                                <button
                                    v-if="g.status !== 'digunakan'"
                                    @click="deleteGelang(g)"
                                    class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold cursor-pointer"
                                >
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/lib/api';
import AdminLayout from '@/components/AdminLayout.vue';
import { useWebNfc } from '@/composables/useWebNfc';

const nfc = useWebNfc();
const ringkasan = ref({ total: 0, digunakan: 0, siap_pakai: 0, rusak_nonaktif: 0 });
const items = ref([]);
const alert = ref({ type: '', message: '' });

const form = ref({ kode_gelang: '', uid: '', tipe: 'NTAG215', keterangan: '' });
const saving = ref(false);

const loadGelang = async () => {
    const { data } = await api.get('/admin/gelang');
    ringkasan.value = data.data.ringkasan;
    items.value = data.data.items;
};

const tapNfcForUid = async () => {
    const ok = await nfc.startScan((uid) => {
        form.value.uid = uid;
        nfc.stopScan();
        alert.value = { type: 'success', message: `UID NFC terbaca: ${uid}` };
    });
    if (!ok && nfc.errorMessage.value) {
        alert.value = { type: 'error', message: nfc.errorMessage.value };
    }
};

const submitGelang = async () => {
    saving.value = true;
    alert.value = { type: '', message: '' };
    try {
        const { data } = await api.post('/admin/gelang', form.value);
        alert.value = { type: 'success', message: data.message };
        form.value = { kode_gelang: '', uid: '', tipe: 'NTAG215', keterangan: '' };
        loadGelang();
    } catch (err) {
        alert.value = { type: 'error', message: err.response?.data?.message || 'Gagal mendaftarkan gelang.' };
    } finally {
        saving.value = false;
    }
};

const toggleKondisi = async (g) => {
    const nextKondisi = g.kondisi === 'baik' ? 'rusak' : 'baik';
    const nextStatus = nextKondisi === 'rusak' ? 'nonaktif' : 'siap_pakai';
    try {
        await api.put(`/admin/gelang/${g.id_gelang}`, { kondisi: nextKondisi, status: nextStatus });
        loadGelang();
    } catch (err) {
        alert.value = { type: 'error', message: err.response?.data?.message || 'Gagal memperbarui kondisi.' };
    }
};

const deleteGelang = async (g) => {
    if (!confirm(`Hapus gelang ${g.kode_gelang || g.uid}?`)) return;
    try {
        await api.delete(`/admin/gelang/${g.id_gelang}`);
        loadGelang();
    } catch (err) {
        alert.value = { type: 'error', message: err.response?.data?.message || 'Gagal menghapus gelang.' };
    }
};

const statusClass = (s) => {
    if (s === 'siap_pakai') return 'bg-emerald-100 text-emerald-800';
    if (s === 'digunakan') return 'bg-sky-100 text-sky-800';
    return 'bg-rose-100 text-rose-800';
};

onMounted(loadGelang);
</script>
