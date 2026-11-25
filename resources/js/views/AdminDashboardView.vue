<template>
    <AdminLayout>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Dashboard Monitoring Kunjungan</h1>
                <p class="text-sm text-slate-500">Pantau arus pengunjung dan ketersediaan gelang NFC secara real-time.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <input
                    v-model="tanggal"
                    @change="loadDashboard"
                    type="date"
                    class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-teal-500"
                />
                <router-link
                    to="/admin/pengunjung"
                    class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold transition"
                >
                    + Pengunjung Baru
                </router-link>
            </div>
        </div>

        <!-- 4 Kartu KPI Kunjungan -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="text-xs font-semibold text-slate-500 uppercase">Total Kunjungan</div>
                <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ kpi.total_pengunjung }}</div>
                <div class="text-xs text-slate-400 mt-1">Menunggu check-in: {{ kpi.menunggu_checkin }}</div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-emerald-200 bg-emerald-50/40 shadow-sm">
                <div class="text-xs font-semibold text-emerald-700 uppercase">Pengunjung Aktif</div>
                <div class="mt-2 text-3xl font-extrabold text-emerald-700">{{ kpi.pengunjung_aktif }}</div>
                <div class="text-xs text-emerald-600 mt-1">Sedang di dalam museum</div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="text-xs font-semibold text-slate-500 uppercase">Kunjungan Selesai</div>
                <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ kpi.kunjungan_selesai }}</div>
                <div class="text-xs text-slate-400 mt-1">Sudah check-out</div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="text-xs font-semibold text-slate-500 uppercase">Rata-rata Durasi</div>
                <div class="mt-2 text-3xl font-extrabold text-teal-700">
                    {{ kpi.rata_rata_durasi }} <span class="text-sm font-semibold text-slate-500">Menit</span>
                </div>
                <div class="text-xs text-slate-400 mt-1">Pada tanggal terpilih</div>
            </div>
        </div>

        <!-- 3 Kartu Status Stok Gelang NFC -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-2xl p-4 border border-slate-200 flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold text-slate-500">Gelang Terpakai (Aktif)</div>
                    <div class="text-2xl font-extrabold text-sky-700 mt-1">{{ gelang.aktif }}</div>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-sky-100 text-sky-800 text-xs font-bold">Digunakan</span>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200 flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold text-slate-500">Gelang Siap Pakai</div>
                    <div class="text-2xl font-extrabold text-emerald-700 mt-1">{{ gelang.siap_pakai }}</div>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold">Stok Loket</span>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200 flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold text-slate-500">Gelang Rusak / Nonaktif</div>
                    <div class="text-2xl font-extrabold text-rose-700 mt-1">{{ gelang.rusak }}</div>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-rose-100 text-rose-800 text-xs font-bold">Nonaktif</span>
            </div>
        </div>

        <!-- Filter Tab Cepat & Tabel Monitoring -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="tab in tabs"
                        :key="tab.key"
                        @click="selectTab(tab.key)"
                        :class="activeTab === tab.key ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer"
                    >
                        {{ tab.label }}
                    </button>
                </div>
                <button
                    @click="exportCsv"
                    class="px-3.5 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition cursor-pointer"
                >
                    Ekspor CSV
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">No. ID</th>
                            <th class="px-4 py-3">Pengunjung</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Gelang NFC</th>
                            <th class="px-4 py-3">Masuk</th>
                            <th class="px-4 py-3">Keluar</th>
                            <th class="px-4 py-3">Durasi</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-if="loading">
                            <td colspan="8" class="px-4 py-8 text-center text-slate-400">Memuat data...</td>
                        </tr>
                        <tr v-else-if="kunjungan.length === 0">
                            <td colspan="8" class="px-4 py-8 text-center text-slate-400">Belum ada data kunjungan pada tanggal ini.</td>
                        </tr>
                        <tr v-for="item in kunjungan" :key="item.id_kunjungan" class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-mono font-bold text-slate-900">#{{ item.nomor_id }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ item.pengunjung?.nama }}</div>
                                <div class="text-xs text-slate-500">{{ item.pengunjung?.asal_daerah }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs font-medium">{{ item.pengunjung?.kategori }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-xs">{{ item.gelang_nfc?.kode_gelang || '-' }}</div>
                                <div class="font-mono text-[11px] text-slate-500">{{ item.gelang_nfc?.uid }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">{{ formatTime(item.waktu_masuk) }}</td>
                            <td class="px-4 py-3 text-xs">{{ formatTime(item.waktu_keluar) }}</td>
                            <td class="px-4 py-3 text-xs font-semibold">{{ item.durasi !== null ? `${item.durasi} mnt` : '-' }}</td>
                            <td class="px-4 py-3">
                                <span :class="statusBadge(item.status)" class="px-2.5 py-1 rounded-full text-[11px] font-bold">
                                    {{ statusLabel(item.status) }}
                                </span>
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

const tanggal = ref(new Date().toISOString().slice(0, 10));
const activeTab = ref('semua');
const loading = ref(false);

const kpi = ref({
    total_pengunjung: 0,
    pengunjung_aktif: 0,
    kunjungan_selesai: 0,
    menunggu_checkin: 0,
    rata_rata_durasi: 0,
});

const gelang = ref({ aktif: 0, siap_pakai: 0, rusak: 0 });
const kunjungan = ref([]);

const tabs = [
    { key: 'semua', label: 'Semua' },
    { key: 'sedang_berkunjung', label: 'Aktif' },
    { key: 'selesai', label: 'Selesai' },
    { key: 'Domestik', label: 'Domestik' },
    { key: 'Mancanegara', label: 'Mancanegara' },
];

const loadDashboard = async () => {
    loading.value = true;
    try {
        const params = { tanggal: tanggal.value };
        if (['sedang_berkunjung', 'selesai'].includes(activeTab.value)) {
            params.status = activeTab.value;
        } else if (['Domestik', 'Mancanegara'].includes(activeTab.value)) {
            params.kategori = activeTab.value;
        }
        const { data } = await api.get('/admin/dashboard', { params });
        kpi.value = data.data.kpi;
        gelang.value = data.data.inventaris_gelang;
        kunjungan.value = data.data.kunjungan;
    } finally {
        loading.value = false;
    }
};

const selectTab = (key) => {
    activeTab.value = key;
    loadDashboard();
};

const formatTime = (val) => {
    if (!val) return '-';
    return new Date(val).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
};

const statusLabel = (s) => {
    if (s === 'terdaftar') return 'Terdaftar';
    if (s === 'sedang_berkunjung') return 'Aktif';
    if (s === 'selesai') return 'Selesai';
    return s;
};

const statusBadge = (s) => {
    if (s === 'sedang_berkunjung') return 'bg-emerald-100 text-emerald-800';
    if (s === 'selesai') return 'bg-slate-200 text-slate-700';
    return 'bg-amber-100 text-amber-800';
};

const exportCsv = () => {
    const headers = ['Nomor ID', 'Tanggal', 'Nama', 'Asal', 'Kategori', 'Kode Gelang', 'UID', 'Masuk', 'Keluar', 'Durasi (Menit)', 'Status'];
    const rows = kunjungan.value.map((k) => [
        k.nomor_id,
        k.tanggal_operasional,
        `"${k.pengunjung?.nama || ''}"`,
        `"${k.pengunjung?.asal_daerah || ''}"`,
        k.pengunjung?.kategori || '',
        k.gelang_nfc?.kode_gelang || '',
        k.gelang_nfc?.uid || '',
        k.waktu_masuk || '',
        k.waktu_keluar || '',
        k.durasi ?? '',
        k.status,
    ]);
    const csv = [headers.join(','), ...rows.map((r) => r.join(','))].join('\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `kunjungan-${tanggal.value}.csv`;
    a.click();
    URL.revokeObjectURL(url);
};

onMounted(loadDashboard);
</script>
