<template>
    <div ref="pageRef" class="min-h-screen bg-slate-50 text-slate-800">
        <!-- Header -->
        <header class="bg-slate-900/95 backdrop-blur text-white sticky top-0 z-30 border-b border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img
                        src="/fav%20icon%20Museum.svg"
                        alt="Logo Museum Tsunami Aceh"
                        class="h-10 w-auto object-contain"
                    />
                    <div>
                        <div class="font-bold text-sm sm:text-base leading-tight">Museum Tsunami Aceh</div>
                        <div class="text-[11px] text-slate-400">Sistem Monitoring Kunjungan NFC</div>
                    </div>
                </div>
                <nav class="hidden md:flex items-center gap-6 text-sm text-slate-300">
                    <a href="#beranda" class="hover:text-white transition">Beranda</a>
                    <a href="#monitoring" class="hover:text-white transition">Monitoring</a>
                    <a href="#tarif" class="hover:text-white transition">Tarif</a>
                    <a href="#pendaftaran" class="hover:text-white transition">Pendaftaran</a>
                </nav>
                <Motion :while-hover="{ scale: 1.04 }" :while-press="{ scale: 0.96 }">
                    <router-link
                        to="/login"
                        class="inline-block px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-500 text-white text-xs sm:text-sm font-semibold transition shadow-sm"
                    >
                        Login Petugas
                    </router-link>
                </Motion>
            </div>
        </header>

        <!-- Hero -->
        <section id="beranda" class="bg-gradient-to-br from-slate-900 via-slate-800 to-teal-950 text-white py-12 sm:py-20 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl">
                    <h1 class="hero-stagger text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                        Selamat Datang di Museum Tsunami Aceh
                    </h1>
                    <p class="hero-stagger mt-4 text-slate-300 text-sm sm:text-base lg:text-lg leading-relaxed">
                        Pantau statistik kunjungan secara langsung dan lakukan pendaftaran pengunjung mandiri secara cepat sebelum mengambil gelang NFC di loket administrasi.
                    </p>
                    <div class="hero-stagger mt-6 flex flex-col sm:flex-row sm:flex-wrap gap-3">
                        <Motion :while-hover="{ scale: 1.03 }" :while-press="{ scale: 0.97 }" class="w-full sm:w-auto">
                            <a href="#pendaftaran" class="inline-flex items-center justify-center w-full sm:w-auto min-h-[44px] px-5 py-3 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-sm transition">
                                Daftar Kunjungan Mandiri
                            </a>
                        </Motion>
                        <Motion :while-hover="{ scale: 1.03 }" :while-press="{ scale: 0.97 }" class="w-full sm:w-auto">
                            <a href="#monitoring" class="inline-flex items-center justify-center w-full sm:w-auto min-h-[44px] px-5 py-3 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-white font-semibold text-sm transition">
                                Lihat Statistik Hari Ini
                            </a>
                        </Motion>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistik Publik -->
        <section id="monitoring" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <Motion :while-hover="{ y: -4 }" class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Pengunjung</div>
                    <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ displayStats.total_pengunjung }}</div>
                    <div class="mt-1 text-xs text-slate-400">Terdaftar hari ini</div>
                </Motion>
                <Motion :while-hover="{ y: -4 }" class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-emerald-200 bg-emerald-50/30">
                    <div class="text-xs font-semibold text-emerald-700 uppercase tracking-wider">Pengunjung Aktif</div>
                    <div class="mt-2 text-3xl font-extrabold text-emerald-700">{{ displayStats.pengunjung_aktif }}</div>
                    <div class="mt-1 text-xs text-emerald-600">Sedang di dalam museum</div>
                </Motion>
                <Motion :while-hover="{ y: -4 }" class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kunjungan Selesai</div>
                    <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ displayStats.kunjungan_selesai }}</div>
                    <div class="mt-1 text-xs text-slate-400">Telah check-out</div>
                </Motion>
            </div>
        </section>

        <!-- Informasi Tarif Tiket / Gelang NFC -->
        <section id="tarif" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
            <div class="mb-6">
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Informasi Tarif Tiket / Gelang NFC</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Tarif masuk Museum Tsunami Aceh (termasuk gelang NFC sekali pakai yang diambil di loket administrasi).
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <Motion :while-hover="{ y: -4 }" class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">Anak-anak / Pelajar</span>
                        <div class="mt-4 text-3xl font-extrabold text-slate-900">IDR 3K,-</div>
                        <p class="mt-2 text-xs text-slate-500">Berlaku untuk pengunjung anak-anak dan pelajar sekolah.</p>
                    </div>
                </Motion>
                <Motion :while-hover="{ y: -4 }" class="bg-white rounded-2xl p-6 border border-teal-200 bg-teal-50/30 shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2.5 py-1 rounded-full bg-teal-100 text-teal-800 text-xs font-bold">Mahasiswa / Dewasa</span>
                        <div class="mt-4 text-3xl font-extrabold text-teal-800">IDR 5K,-</div>
                        <p class="mt-2 text-xs text-slate-600">Berlaku untuk pengunjung domestik dewasa dan mahasiswa.</p>
                    </div>
                </Motion>
                <Motion :while-hover="{ y: -4 }" class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2.5 py-1 rounded-full bg-indigo-100 text-indigo-800 text-xs font-bold">Asing / WNA</span>
                        <div class="mt-4 text-3xl font-extrabold text-slate-900">IDR 20K,-</div>
                        <p class="mt-2 text-xs text-slate-500">Berlaku untuk wisatawan mancanegara / warga negara asing.</p>
                    </div>
                </Motion>
            </div>
        </section>

        <!-- Zona Edukasi Memorial & Kategori -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Zona Edukasi Memorial</h2>
                    <p class="text-sm text-slate-500 mt-1">Mengenal ruang refleksi dan edukasi mitigasi bencana di Museum Tsunami Aceh.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 rounded-full bg-sky-100 text-sky-800 text-xs font-semibold">Domestik</span>
                    <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-800 text-xs font-semibold">Mancanegara</span>
                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-semibold">Pelajar/Mahasiswa</span>
                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">Rombongan</span>
                </div>
            </div>

            <div class="zona-grid grid md:grid-cols-3 gap-5">
                <div class="zona-card bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                    <div class="w-10 h-10 rounded-xl bg-slate-900 text-teal-300 flex items-center justify-center font-bold text-sm mb-4">01</div>
                    <h3 class="font-bold text-slate-900 text-lg">Lorong Tsunami & Sumur Doa</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Lorong sempit dan gelap dengan gemericik air yang menghadirkan suasana refleksi mendalam menuju ruang Sumur Doa (Chamber of Blessings).
                    </p>
                </div>
                <div class="zona-card bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                    <div class="w-10 h-10 rounded-xl bg-slate-900 text-teal-300 flex items-center justify-center font-bold text-sm mb-4">02</div>
                    <h3 class="font-bold text-slate-900 text-lg">Ruang Audio Visual</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Menampilkan dokumentasi sejarah bencana tsunami 26 Desember 2004 serta materi edukasi kesiapsiagaan bencana bagi generasi mendatang.
                    </p>
                </div>
                <div class="zona-card bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                    <div class="w-10 h-10 rounded-xl bg-slate-900 text-teal-300 flex items-center justify-center font-bold text-sm mb-4">03</div>
                    <h3 class="font-bold text-slate-900 text-lg">Jembatan Harapan</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Bridge of Hope yang dihiasi bendera negara-negara sahabat sebagai simbol solidaritas kemanusiaan dan kebangkitan masyarakat Aceh.
                    </p>
                </div>
            </div>
        </section>

        <!-- Formulir Pendaftaran Mandiri -->
        <section id="pendaftaran" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
            <div class="form-reveal bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
                <div class="mb-6">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Pendaftaran Pengunjung Mandiri</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Isi formulir berikut sebelum menuju loket administrasi untuk menautkan gelang NFC kunjungan Anda.
                    </p>
                </div>

                <Motion
                    v-if="feedback.message"
                    :initial="{ opacity: 0, y: -8 }"
                    :animate="{ opacity: 1, y: 0 }"
                    :class="feedback.type === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800'"
                    class="mb-6 p-4 rounded-xl border text-sm font-medium"
                >
                    {{ feedback.message }}
                </Motion>

                <form @submit.prevent="submitForm" class="space-y-4">
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                            <input v-model="form.nama" type="text" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="Contoh: Teuku Rasyid" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Pengunjung *</label>
                            <select v-model="form.kategori" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
                                <option value="Domestik">Domestik</option>
                                <option value="Mancanegara">Mancanegara</option>
                                <option value="Pelajar/Mahasiswa">Pelajar/Mahasiswa</option>
                                <option value="Rombongan">Rombongan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Asal Daerah / Negara *</label>
                            <input v-model="form.asal_daerah" type="text" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="Contoh: Banda Aceh / Malaysia" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin</label>
                            <select v-model="form.jenis_kelamin" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir</label>
                            <input v-model="form.tanggal_lahir" type="date" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Instansi / Sekolah / Kampus</label>
                            <input v-model="form.instansi" type="text" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="Opsional" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Identitas</label>
                            <select v-model="form.jenis_identitas" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
                                <option value="">-- Pilih --</option>
                                <option value="KTP">KTP</option>
                                <option value="Paspor">Paspor</option>
                                <option value="Kartu Pelajar">Kartu Pelajar</option>
                                <option value="SIM">SIM</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Identitas</label>
                            <input v-model="form.nomor_identitas" type="text" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="Opsional" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">No. Telepon</label>
                            <input v-model="form.no_telepon" type="text" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="08xxxxxxxxxx" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                            <input v-model="form.email" type="email" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="nama@email.com" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
                        <textarea v-model="form.alamat" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="Alamat lengkap (opsional)"></textarea>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <Motion :while-hover="{ scale: 1.02 }" :while-press="{ scale: 0.97 }">
                            <button
                                type="submit"
                                :disabled="submitting"
                                class="px-6 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 disabled:opacity-60 text-white font-semibold text-sm transition cursor-pointer"
                            >
                                {{ submitting ? 'Mengirim...' : 'Kirim Pendaftaran' }}
                            </button>
                        </Motion>
                        <button
                            type="button"
                            @click="resetForm"
                            class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm transition cursor-pointer"
                        >
                            Reset
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <footer class="bg-slate-900 text-slate-400 text-xs py-6 text-center">
            &copy; {{ new Date().getFullYear() }} Museum Tsunami Aceh — Sistem Manajemen Pengunjung Berbasis Web NFC.
        </footer>
    </div>
</template>

<script setup>
import { ref, reactive, onMounted, onUnmounted } from 'vue';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { Motion } from 'motion-v';
import api from '@/lib/api';
import { useLenis } from '@/composables/useLenis';

gsap.registerPlugin(ScrollTrigger);
useLenis();

const pageRef = ref(null);
let gsapCtx = null;

const displayStats = reactive({
    total_pengunjung: 0,
    pengunjung_aktif: 0,
    kunjungan_selesai: 0,
    rata_rata_durasi: 0,
});

const emptyForm = () => ({
    nama: '',
    jenis_kelamin: '',
    tanggal_lahir: '',
    jenis_identitas: '',
    nomor_identitas: '',
    asal_daerah: '',
    instansi: '',
    kategori: 'Domestik',
    no_telepon: '',
    email: '',
    alamat: '',
});

const form = ref(emptyForm());
const submitting = ref(false);
const feedback = ref({ type: '', message: '' });

const animateStats = (target) => {
    gsap.to(displayStats, {
        total_pengunjung: target.total_pengunjung || 0,
        pengunjung_aktif: target.pengunjung_aktif || 0,
        kunjungan_selesai: target.kunjungan_selesai || 0,
        rata_rata_durasi: target.rata_rata_durasi || 0,
        duration: 0.9,
        ease: 'power2.out',
        snap: {
            total_pengunjung: 1,
            pengunjung_aktif: 1,
            kunjungan_selesai: 1,
            rata_rata_durasi: 1,
        },
    });
};

const loadStats = async () => {
    try {
        const { data } = await api.get('/public/stats');
        animateStats(data.data);
    } catch {
        // ignore
    }
};

const resetForm = () => {
    form.value = emptyForm();
    feedback.value = { type: '', message: '' };
};

const submitForm = async () => {
    submitting.value = true;
    feedback.value = { type: '', message: '' };
    try {
        const payload = { ...form.value };
        Object.keys(payload).forEach((k) => {
            if (payload[k] === '') payload[k] = null;
        });
        const { data } = await api.post('/public/pendaftaran', payload);
        feedback.value = { type: 'success', message: data.message };
        form.value = emptyForm();
        loadStats();
    } catch (err) {
        const msg = err.response?.data?.message || 'Gagal mengirim pendaftaran. Periksa kembali isian Anda.';
        feedback.value = { type: 'error', message: msg };
    } finally {
        submitting.value = false;
    }
};

onMounted(() => {
    loadStats();

    gsapCtx = gsap.context(() => {
        gsap.from('.hero-stagger', {
            y: 24,
            opacity: 0,
            duration: 0.7,
            stagger: 0.1,
            ease: 'power3.out',
        });

        gsap.from('.stat-card', {
            y: 20,
            opacity: 0,
            duration: 0.6,
            stagger: 0.08,
            delay: 0.25,
            ease: 'power2.out',
        });

        gsap.from('.zona-card', {
            y: 30,
            opacity: 0,
            duration: 0.65,
            stagger: 0.12,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: '.zona-grid',
                start: 'top 85%',
                once: true,
            },
        });

        gsap.from('.form-reveal', {
            y: 28,
            opacity: 0,
            duration: 0.7,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: '.form-reveal',
                start: 'top 85%',
                once: true,
            },
        });
    }, pageRef.value);
});

onUnmounted(() => {
    gsapCtx?.revert();
});
</script>
