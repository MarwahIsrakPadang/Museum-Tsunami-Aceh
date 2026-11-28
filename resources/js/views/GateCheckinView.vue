<template>
    <div class="min-h-screen bg-slate-100 pb-10">
        <!-- Mobile-first Topbar -->
        <header class="bg-emerald-800 text-white sticky top-0 z-30 shadow-sm">
            <div class="max-w-3xl mx-auto px-4 h-14 flex items-center justify-between">
                <div>
                    <div class="font-bold text-sm leading-tight">Gate In — Check-in Masuk</div>
                    <div class="text-[11px] text-emerald-200">{{ auth.user?.nama }}</div>
                </div>
                <div class="flex items-center gap-2">
                    <router-link v-if="auth.role === 'admin'" to="/admin/dashboard" class="px-2.5 py-1 rounded-lg bg-emerald-700 text-xs font-semibold">Admin</router-link>
                    <button @click="handleLogout" class="px-2.5 py-1 rounded-lg bg-emerald-950/60 text-xs font-semibold cursor-pointer">Keluar</button>
                </div>
            </div>
        </header>

        <main class="max-w-3xl mx-auto px-4 pt-5 space-y-5">
            <!-- Indikator -->
            <div class="grid grid-cols-3 gap-3">
                <div class="bg-white rounded-2xl p-3.5 border border-slate-200 text-center">
                    <div class="text-[11px] font-semibold text-slate-500 uppercase">Total Check-in</div>
                    <div class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ stats.total_checkin }}</div>
                </div>
                <div class="bg-white rounded-2xl p-3.5 border border-emerald-200 text-center">
                    <div class="text-[11px] font-semibold text-emerald-700 uppercase">Aktif di Dalam</div>
                    <div class="text-2xl font-extrabold text-emerald-700 mt-0.5">{{ stats.pengunjung_aktif }}</div>
                </div>
                <div class="bg-white rounded-2xl p-3.5 border border-slate-200 text-center">
                    <div class="text-[11px] font-semibold text-slate-500 uppercase">Sensor NFC</div>
                    <div class="text-xs font-extrabold mt-2" :class="nfc.isSupported ? 'text-emerald-700' : 'text-amber-600'">
                        {{ nfc.sensorStatus }}
                    </div>
                </div>
            </div>

            <!-- Panel Pemindaian Web NFC -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm space-y-4">
                <button
                    @click="toggleScan"
                    :class="nfc.isScanning ? 'bg-amber-500 hover:bg-amber-600' : 'bg-emerald-600 hover:bg-emerald-700'"
                    class="w-full py-4 rounded-2xl text-white font-extrabold text-base shadow-sm transition cursor-pointer"
                >
                    {{ nfc.isScanning ? 'Memindai Gelang NFC... (Ketuk untuk Berhenti)' : 'Aktifkan Pembacaan Web NFC' }}
                </button>

                <div v-if="nfc.errorMessage" class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium">
                    {{ nfc.errorMessage }}
                </div>

                <!-- Input Fallback Pencarian Manual -->
                <div class="pt-2 border-t border-slate-100">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Cari Pengunjung Tertaut (Nama / Nomor ID)</label>
                    <div class="flex gap-2">
                        <input
                            v-model="searchQuery"
                            @input="searchManual"
                            type="text"
                            placeholder="Ketik nama atau nomor ID (mis. 003)..."
                            class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                        />
                    </div>
                    <div v-if="searchResults.length > 0" class="mt-2 divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden">
                        <div v-for="item in searchResults" :key="item.id_kunjungan" class="p-3 flex items-center justify-between bg-slate-50/50">
                            <div>
                                <div class="font-bold text-sm text-slate-900">#{{ item.nomor_id }} — {{ item.pengunjung?.nama }}</div>
                                <div class="text-xs text-slate-500">{{ item.gelang_nfc?.kode_gelang }} • {{ item.gelang_nfc?.uid }}</div>
                            </div>
                            <button
                                @click="processCheckin({ id_kunjungan: item.id_kunjungan })"
                                class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold cursor-pointer"
                            >
                                Check-in
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel Hasil Validasi -->
            <Motion
                v-if="result"
                :key="result.message + (result.data?.id_kunjungan || '')"
                :initial="{ opacity: 0, scale: 0.95, y: 10 }"
                :animate="{ opacity: 1, scale: 1, y: 0 }"
                :transition="{ duration: 0.25 }"
                :class="result.success ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white'"
                class="rounded-2xl p-6 shadow-md"
            >
                <div class="text-xs font-bold uppercase tracking-wider opacity-85">
                    {{ result.success ? 'Validasi Berhasil' : 'Validasi Ditolak' }}
                </div>
                <div class="text-2xl font-extrabold mt-1">{{ result.message }}</div>

                <div v-if="result.success && result.data" class="mt-4 grid grid-cols-2 gap-3 bg-white/15 rounded-xl p-4 text-sm">
                    <div>
                        <div class="text-[11px] opacity-80">Nomor ID Harian</div>
                        <div class="font-extrabold text-lg">#{{ result.data.nomor_id }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] opacity-80">Kode Gelang</div>
                        <div class="font-bold">{{ result.data.kode_gelang || '-' }}</div>
                    </div>
                    <div class="col-span-2">
                        <div class="text-[11px] opacity-80">Nama Pengunjung</div>
                        <div class="font-bold text-base">{{ result.data.nama }} ({{ result.data.asal_daerah }})</div>
                    </div>
                    <div>
                        <div class="text-[11px] opacity-80">UID Chip</div>
                        <div class="font-mono text-xs">{{ result.data.uid }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] opacity-80">Waktu Masuk</div>
                        <div class="font-bold">{{ formatTime(result.data.waktu_masuk) }}</div>
                    </div>
                </div>
            </Motion>

            <!-- Tabel Riwayat Masuk Terbaru -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-100 font-bold text-sm text-slate-900">
                    Riwayat Masuk Terbaru
                </div>
                <div class="divide-y divide-slate-100">
                    <div v-if="recent.length === 0" class="p-6 text-center text-xs text-slate-400">Belum ada data check-in hari ini.</div>
                    <div v-for="r in recent" :key="r.id_kunjungan" class="px-4 py-3 flex items-center justify-between text-sm">
                        <div>
                            <div class="font-bold text-slate-900">#{{ r.nomor_id }} {{ r.pengunjung?.nama }}</div>
                            <div class="text-xs text-slate-500">{{ r.gelang_nfc?.kode_gelang }} • {{ r.pengunjung?.asal_daerah }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold text-emerald-700 text-xs">{{ formatTime(r.waktu_masuk) }}</div>
                            <div class="text-[11px] text-slate-400">{{ r.status }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { Motion } from 'motion-v';
import api from '@/lib/api';
import { useAuthStore } from '@/stores/auth';
import { useWebNfc } from '@/composables/useWebNfc';

const auth = useAuthStore();
const router = useRouter();
const nfc = useWebNfc();

const stats = ref({ total_checkin: 0, pengunjung_aktif: 0, menunggu_checkin: 0 });
const recent = ref([]);
const searchQuery = ref('');
const searchResults = ref([]);
const result = ref(null);

const loadRecent = async () => {
    const { data } = await api.get('/gate/checkin/recent');
    stats.value = data.data.stats;
    recent.value = data.data.recent;
};

const searchManual = async () => {
    if (!searchQuery.value.trim()) {
        searchResults.value = [];
        return;
    }
    const { data } = await api.get('/gate/checkin/search', { params: { q: searchQuery.value } });
    searchResults.value = data.data;
};

const processCheckin = async (payload) => {
    try {
        const { data } = await api.post('/gate/checkin', payload);
        result.value = data;
        searchQuery.value = '';
        searchResults.value = [];
        loadRecent();
    } catch (err) {
        result.value = err.response?.data || { success: false, message: 'Gagal memproses check-in.' };
    }
};

const toggleScan = async () => {
    if (nfc.isScanning.value) {
        nfc.stopScan();
        return;
    }
    await nfc.startScan((uid) => {
        processCheckin({ uid });
    });
};

const formatTime = (val) => {
    if (!val) return '-';
    return new Date(val).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
};

const handleLogout = async () => {
    nfc.stopScan();
    await auth.logout();
    router.push('/login');
};

onMounted(loadRecent);
</script>
