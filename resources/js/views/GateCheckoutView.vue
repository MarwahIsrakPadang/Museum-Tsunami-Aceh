<template>
    <div class="min-h-screen bg-slate-100 pb-10">
        <!-- Mobile-first Topbar -->
        <header class="bg-amber-700 text-white sticky top-0 z-30 shadow-sm">
            <div class="max-w-3xl mx-auto px-4 h-14 flex items-center justify-between">
                <div>
                    <div class="font-bold text-sm leading-tight">Gate Out — Check-out Keluar</div>
                    <div class="text-[11px] text-amber-100">{{ auth.user?.nama }}</div>
                </div>
                <div class="flex items-center gap-2">
                    <router-link v-if="auth.role === 'admin'" to="/admin/dashboard" class="px-2.5 py-1 rounded-lg bg-amber-600 text-xs font-semibold">Admin</router-link>
                    <button @click="handleLogout" class="px-2.5 py-1 rounded-lg bg-amber-950/50 text-xs font-semibold cursor-pointer">Keluar</button>
                </div>
            </div>
        </header>

        <main class="max-w-3xl mx-auto px-4 pt-5 space-y-5">
            <!-- Pengingat Gelang Sekali Pakai -->
            <div class="p-3 rounded-xl bg-amber-100 border border-amber-300 text-amber-900 text-xs font-bold text-center">
                Gelang Sekali Pakai: DIBAWA PULANG oleh pengunjung setelah Check-out
            </div>

            <!-- Indikator -->
            <div class="grid grid-cols-3 gap-3">
                <div class="bg-white rounded-2xl p-3.5 border border-slate-200 text-center">
                    <div class="text-[11px] font-semibold text-slate-500 uppercase">Total Check-out</div>
                    <div class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ stats.total_checkout }}</div>
                </div>
                <div class="bg-white rounded-2xl p-3.5 border border-emerald-200 text-center">
                    <div class="text-[11px] font-semibold text-emerald-700 uppercase">Di Dalam</div>
                    <div class="text-2xl font-extrabold text-emerald-700 mt-0.5">{{ stats.pengunjung_di_dalam }}</div>
                </div>
                <div class="bg-white rounded-2xl p-3.5 border border-slate-200 text-center">
                    <div class="text-[11px] font-semibold text-slate-500 uppercase">Rata-rata</div>
                    <div class="text-xl font-extrabold text-teal-700 mt-1">{{ stats.rata_rata_durasi }} <span class="text-xs">mnt</span></div>
                </div>
            </div>

            <!-- Panel Pemindaian Web NFC -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm space-y-4">
                <button
                    @click="toggleScan"
                    :class="nfc.isScanning ? 'bg-slate-800 hover:bg-slate-900' : 'bg-amber-600 hover:bg-amber-700'"
                    class="w-full py-4 rounded-2xl text-white font-extrabold text-base shadow-sm transition cursor-pointer"
                >
                    {{ nfc.isScanning ? 'Memindai Gelang NFC... (Ketuk untuk Berhenti)' : 'Aktifkan Pembacaan Web NFC' }}
                </button>

                <div v-if="nfc.errorMessage" class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium">
                    {{ nfc.errorMessage }}
                </div>

                <!-- Input Fallback Pencarian Manual -->
                <div class="pt-2 border-t border-slate-100">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Cari Pengunjung Aktif (Nama / Nomor ID)</label>
                    <input
                        v-model="searchQuery"
                        @input="searchManual"
                        type="text"
                        placeholder="Ketik nama atau nomor ID pengunjung aktif..."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500"
                    />
                    <div v-if="searchResults.length > 0" class="mt-2 divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden">
                        <div v-for="item in searchResults" :key="item.id_kunjungan" class="p-3 flex items-center justify-between bg-slate-50/50">
                            <div>
                                <div class="font-bold text-sm text-slate-900">#{{ item.nomor_id }} — {{ item.pengunjung?.nama }}</div>
                                <div class="text-xs text-slate-500">Masuk: {{ formatTime(item.waktu_masuk) }} • {{ item.gelang_nfc?.kode_gelang }}</div>
                            </div>
                            <button
                                @click="processCheckout({ id_kunjungan: item.id_kunjungan })"
                                class="px-3.5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold cursor-pointer"
                            >
                                Check-out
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
                :class="result.success ? 'bg-teal-700 text-white' : 'bg-rose-600 text-white'"
                class="rounded-2xl p-6 shadow-md"
            >
                <div class="text-xs font-bold uppercase tracking-wider opacity-85">
                    {{ result.success ? 'Check-out Berhasil' : 'Validasi Ditolak' }}
                </div>
                <div class="text-2xl font-extrabold mt-1">{{ result.message }}</div>

                <div v-if="result.success && result.data" class="mt-4 space-y-3">
                    <div class="bg-white text-teal-900 rounded-xl p-4 text-center">
                        <div class="text-xs font-bold uppercase tracking-wider text-teal-700">Total Durasi Berkunjung</div>
                        <div class="text-3xl font-extrabold mt-1">{{ result.data.durasi }} Menit</div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 bg-white/15 rounded-xl p-4 text-sm">
                        <div class="col-span-2">
                            <div class="text-[11px] opacity-80">Pengunjung</div>
                            <div class="font-bold text-base">#{{ result.data.nomor_id }} — {{ result.data.nama }} ({{ result.data.asal_daerah }})</div>
                        </div>
                        <div>
                            <div class="text-[11px] opacity-80">Waktu Masuk</div>
                            <div class="font-bold">{{ formatTime(result.data.waktu_masuk) }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] opacity-80">Waktu Keluar</div>
                            <div class="font-bold">{{ formatTime(result.data.waktu_keluar) }}</div>
                        </div>
                    </div>
                </div>
            </Motion>

            <!-- Tabel Riwayat Selesai Terbaru -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-100 font-bold text-sm text-slate-900">
                    Riwayat Selesai Terbaru
                </div>
                <div class="divide-y divide-slate-100">
                    <div v-if="recent.length === 0" class="p-6 text-center text-xs text-slate-400">Belum ada kunjungan selesai hari ini.</div>
                    <div v-for="r in recent" :key="r.id_kunjungan" class="px-4 py-3 flex items-center justify-between text-sm">
                        <div>
                            <div class="font-bold text-slate-900">#{{ r.nomor_id }} {{ r.pengunjung?.nama }}</div>
                            <div class="text-xs text-slate-500">{{ formatTime(r.waktu_masuk) }} &rarr; {{ formatTime(r.waktu_keluar) }}</div>
                        </div>
                        <div class="text-right">
                            <span class="px-2.5 py-1 rounded-full bg-teal-100 text-teal-800 text-xs font-bold">
                                {{ r.durasi }} Menit
                            </span>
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

const stats = ref({ total_checkout: 0, pengunjung_di_dalam: 0, rata_rata_durasi: 0 });
const recent = ref([]);
const searchQuery = ref('');
const searchResults = ref([]);
const result = ref(null);

const loadRecent = async () => {
    const { data } = await api.get('/gate/checkout/recent');
    stats.value = data.data.stats;
    recent.value = data.data.recent;
};

const searchManual = async () => {
    if (!searchQuery.value.trim()) {
        searchResults.value = [];
        return;
    }
    const { data } = await api.get('/gate/checkout/search', { params: { q: searchQuery.value } });
    searchResults.value = data.data;
};

const processCheckout = async (payload) => {
    try {
        const { data } = await api.post('/gate/checkout', payload);
        result.value = data;
        searchQuery.value = '';
        searchResults.value = [];
        loadRecent();
    } catch (err) {
        result.value = err.response?.data || { success: false, message: 'Gagal memproses check-out.' };
    }
};

const toggleScan = async () => {
    if (nfc.isScanning.value) {
        nfc.stopScan();
        return;
    }
    await nfc.startScan((uid) => {
        processCheckout({ uid });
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
