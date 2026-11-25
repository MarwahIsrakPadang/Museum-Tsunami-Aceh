<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-teal-950 flex items-center justify-center p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">
            <div class="text-center mb-6">
                <div class="w-12 h-12 rounded-2xl bg-teal-600 text-white font-extrabold text-lg flex items-center justify-center mx-auto mb-3 shadow-md">
                    MTA
                </div>
                <h1 class="text-xl font-bold text-slate-900">Login Petugas Museum</h1>
                <p class="text-xs text-slate-500 mt-1">Museum Tsunami Aceh • Sistem Gelang NFC</p>
            </div>

            <div v-if="errorMsg" class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                {{ errorMsg }}
            </div>

            <form @submit.prevent="handleLogin" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                    <input
                        v-model="username"
                        type="text"
                        required
                        autocomplete="username"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"
                        placeholder="Masukkan username"
                    />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                    <input
                        v-model="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"
                        placeholder="Masukkan password"
                    />
                </div>

                <button
                    type="submit"
                    :disabled="loading"
                    class="w-full py-3 rounded-xl bg-teal-600 hover:bg-teal-700 disabled:opacity-60 text-white font-bold text-sm transition cursor-pointer"
                >
                    {{ loading ? 'Memverifikasi...' : 'Masuk' }}
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <router-link to="/" class="text-xs font-semibold text-teal-700 hover:underline">
                    &larr; Kembali ke Beranda Publik
                </router-link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const router = useRouter();

const username = ref('');
const password = ref('');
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
