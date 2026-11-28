<template>
    <div class="min-h-screen bg-slate-50 flex flex-col">
        <header class="bg-slate-900 text-white shadow-sm sticky top-0 z-30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
                <div class="flex items-center gap-4 lg:gap-6 min-w-0">
                    <router-link to="/admin/dashboard" class="flex items-center gap-2.5 font-bold text-base tracking-tight shrink-0">
                        <img
                            src="/fav%20icon%20Museum.svg"
                            alt="Logo Museum Tsunami Aceh"
                            class="h-9 w-auto object-contain"
                        />
                        <span class="hidden sm:inline">Museum Tsunami Aceh</span>
                    </router-link>

                    <nav class="hidden md:flex items-center gap-1 text-sm">
                        <router-link
                            to="/admin/dashboard"
                            class="px-3 py-1.5 rounded-lg transition text-slate-300 hover:text-white hover:bg-slate-800"
                            active-class="!bg-teal-600 !text-white font-semibold"
                            exact-active-class="!bg-teal-600 !text-white font-semibold"
                        >
                            Dashboard
                        </router-link>
                        <router-link
                            to="/admin/pengunjung"
                            class="px-3 py-1.5 rounded-lg transition text-slate-300 hover:text-white hover:bg-slate-800"
                            active-class="!bg-teal-600 !text-white font-semibold"
                        >
                            Pengunjung
                        </router-link>
                        <router-link
                            to="/admin/gelang"
                            class="px-3 py-1.5 rounded-lg transition text-slate-300 hover:text-white hover:bg-slate-800"
                            active-class="!bg-teal-600 !text-white font-semibold"
                        >
                            Gelang NFC
                        </router-link>
                        <span class="inline-block h-4 w-px bg-slate-700 mx-1"></span>
                        <router-link
                            to="/gate/checkin"
                            class="px-3 py-1.5 rounded-lg transition text-emerald-300 hover:bg-slate-800"
                        >
                            Gate In
                        </router-link>
                        <router-link
                            to="/gate/checkout"
                            class="px-3 py-1.5 rounded-lg transition text-amber-300 hover:bg-slate-800"
                        >
                            Gate Out
                        </router-link>
                    </nav>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="hidden sm:block text-right">
                        <div class="text-xs font-semibold text-white">{{ auth.user?.nama }}</div>
                        <div class="text-[11px] text-slate-400 uppercase tracking-wider">{{ auth.user?.role }}</div>
                    </div>
                    <button
                        @click="handleLogout"
                        class="min-h-[36px] px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-rose-600 text-xs font-semibold text-slate-200 hover:text-white transition cursor-pointer"
                    >
                        Keluar
                    </button>
                </div>
            </div>

            <!-- Mobile Nav Bar (Android & iOS) -->
            <nav class="md:hidden border-t border-slate-800 px-3 py-2 flex items-center gap-1.5 overflow-x-auto no-scrollbar text-xs">
                <router-link
                    to="/admin/dashboard"
                    class="px-3 py-1.5 rounded-lg whitespace-nowrap text-slate-300 hover:bg-slate-800"
                    active-class="!bg-teal-600 !text-white font-semibold"
                    exact-active-class="!bg-teal-600 !text-white font-semibold"
                >
                    Dashboard
                </router-link>
                <router-link
                    to="/admin/pengunjung"
                    class="px-3 py-1.5 rounded-lg whitespace-nowrap text-slate-300 hover:bg-slate-800"
                    active-class="!bg-teal-600 !text-white font-semibold"
                >
                    Pengunjung
                </router-link>
                <router-link
                    to="/admin/gelang"
                    class="px-3 py-1.5 rounded-lg whitespace-nowrap text-slate-300 hover:bg-slate-800"
                    active-class="!bg-teal-600 !text-white font-semibold"
                >
                    Gelang NFC
                </router-link>
                <router-link
                    to="/gate/checkin"
                    class="px-3 py-1.5 rounded-lg whitespace-nowrap text-emerald-300 hover:bg-slate-800"
                >
                    Gate In
                </router-link>
                <router-link
                    to="/gate/checkout"
                    class="px-3 py-1.5 rounded-lg whitespace-nowrap text-amber-300 hover:bg-slate-800"
                >
                    Gate Out
                </router-link>
            </nav>
        </header>

        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <slot />
        </main>
    </div>
</template>

<script setup>
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const router = useRouter();

const handleLogout = async () => {
    await auth.logout();
    router.push('/login');
};
</script>
