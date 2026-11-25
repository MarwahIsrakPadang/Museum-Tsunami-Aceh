import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

import HomeView from '@/views/HomeView.vue';
import LoginView from '@/views/LoginView.vue';
import AdminDashboardView from '@/views/AdminDashboardView.vue';
import AdminPengunjungView from '@/views/AdminPengunjungView.vue';
import AdminGelangView from '@/views/AdminGelangView.vue';
import GateCheckinView from '@/views/GateCheckinView.vue';
import GateCheckoutView from '@/views/GateCheckoutView.vue';

const routes = [
    { path: '/', name: 'home', component: HomeView },
    { path: '/login', name: 'login', component: LoginView, meta: { guestOnly: true } },
    {
        path: '/admin/dashboard',
        name: 'admin.dashboard',
        component: AdminDashboardView,
        meta: { requiresAuth: true, roles: ['admin'] },
    },
    {
        path: '/admin/pengunjung',
        name: 'admin.pengunjung',
        component: AdminPengunjungView,
        meta: { requiresAuth: true, roles: ['admin'] },
    },
    {
        path: '/admin/gelang',
        name: 'admin.gelang',
        component: AdminGelangView,
        meta: { requiresAuth: true, roles: ['admin'] },
    },
    {
        path: '/gate/checkin',
        name: 'gate.checkin',
        component: GateCheckinView,
        meta: { requiresAuth: true, roles: ['checkin', 'admin'] },
    },
    {
        path: '/gate/checkout',
        name: 'gate.checkout',
        component: GateCheckoutView,
        meta: { requiresAuth: true, roles: ['checkout', 'admin'] },
    },
    { path: '/:pathMatch(.*)*', redirect: '/' },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

function defaultRouteForRole(role) {
    if (role === 'admin') return '/admin/dashboard';
    if (role === 'checkin') return '/gate/checkin';
    if (role === 'checkout') return '/gate/checkout';
    return '/';
}

router.beforeEach((to) => {
    const auth = useAuthStore();

    if (to.meta.guestOnly && auth.isAuthenticated) {
        return defaultRouteForRole(auth.role);
    }

    if (to.meta.requiresAuth) {
        if (!auth.isAuthenticated) {
            return { name: 'login', query: { redirect: to.fullPath } };
        }
        if (to.meta.roles && !to.meta.roles.includes(auth.role)) {
            return defaultRouteForRole(auth.role);
        }
    }

    return true;
});

export default router;
