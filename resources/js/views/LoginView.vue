<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-teal-950 flex items-center justify-center p-4">
        <Motion
            :initial="{ opacity: 0, y: 24, scale: 0.97 }"
            :animate="{ opacity: 1, y: 0, scale: 1 }"
            :transition="{ duration: 0.45, ease: 'easeOut' }"
            class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8"
        >
            <div class="text-center mb-6">
                <img
                    src="/fav%20icon%20Museum.svg"
                    alt="Logo Museum Tsunami Aceh"
                    class="h-20 w-auto object-contain mx-auto mb-3 brightness-0"
                />
                <h1 class="text-xl font-bold text-slate-900">Login Petugas Museum</h1>
                <p class="text-xs text-slate-500 mt-1">Museum Tsunami Aceh • Sistem Gelang NFC</p>
            </div>

            <Motion
                v-if="errorMsg"
                :initial="{ opacity: 0, y: -6 }"
                :animate="{ opacity: 1, y: 0 }"
                class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold"
            >
                {{ errorMsg }}
            </Motion>

            <form @submit.prevent="handleLogin" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                    <div class="relative">
                        <UserRound class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                        <input
                            v-model="username"
                            type="text"
                            required
                            autocomplete="username"
                            class="w-full rounded-xl border border-slate-300 pl-10 pr-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"
                            placeholder="Masukkan username"
                        />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                    <div class="relative">
                        <input
                            v-model="password"
                            :type="showPassword ? 'text' : 'password'"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-xl border border-slate-300 pl-3.5 pr-10 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"
                            placeholder="Masukkan password"
                        />
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition cursor-pointer"
                            :aria-label="showPassword ? 'Sembunyikan password' : 'Lihat password'"
                        >
                            <Eye v-if="showPassword" class="w-4 h-4" />
                            <EyeOff v-else class="w-4 h-4" />
                        </button>
                    </div>
                </div>

                <Motion :while-hover="{ scale: 1.01 }" :while-press="{ scale: 0.98 }">
                    <button
                        type="submit"
                        :disabled="loading"
                        class="w-full py-3 rounded-xl bg-teal-600 hover:bg-teal-700 disabled:opacity-60 text-white font-bold text-sm transition cursor-pointer"
                    >
                        {{ loading ? 'Memverifikasi...' : 'Masuk' }}
                    </button>
                </Motion>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <router-link to="/" class="text-xs font-semibold text-teal-700 hover:underline">
                    &larr; Kembali ke Beranda Publik
                </router-link>
            </div>
        </Motion>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { Motion } from 'motion-v';
import { UserRound, Eye, EyeOff } from 'lucide-vue-next';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const router = useRouter();

const username = ref('');
const password = ref('');
const showPassword = ref(false);
const loading = ref(false);
const errorMsg = ref('');

const handleLogin = async () => {
    loading.value = true;
    errorMsg.value = '';
    try {
        const user = await auth.login(username.value, password.value);
        if (user.role === 'admin') router.push('/admin/dashboard');
        else if (user.role === 'checkin') router.push('/gate/checkin');
        else if (user.role === 'checkout') router.push('/gate/checkout');
        else router.push('/');
    } catch (err) {
        errorMsg.value = err.response?.data?.message || 'Username atau password salah.';
    } finally {
        loading.value = false;
    }
};
</script>
