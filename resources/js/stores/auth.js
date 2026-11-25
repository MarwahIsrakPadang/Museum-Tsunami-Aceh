import { defineStore } from 'pinia';
import api from '@/lib/api';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        token: localStorage.getItem('mta_token') || null,
        user: JSON.parse(localStorage.getItem('mta_user') || 'null'),
    }),

    getters: {
        isAuthenticated: (state) => !!state.token && !!state.user,
        role: (state) => state.user?.role || null,
    },

    actions: {
        async login(username, password) {
            const { data } = await api.post('/login', { username, password });
            this.token = data.data.token;
            this.user = data.data.user;
            localStorage.setItem('mta_token', this.token);
            localStorage.setItem('mta_user', JSON.stringify(this.user));
            return this.user;
        },

        async fetchMe() {
            if (!this.token) return null;
            try {
                const { data } = await api.get('/me');
                this.user = data.data;
                localStorage.setItem('mta_user', JSON.stringify(this.user));
                return this.user;
            } catch {
                this.clearAuth();
                return null;
            }
        },

        async logout() {
            try {
                if (this.token) {
                    await api.post('/logout');
                }
            } catch {
                // ignore
            } finally {
                this.clearAuth();
            }
        },

        clearAuth() {
            this.token = null;
            this.user = null;
            localStorage.removeItem('mta_token');
            localStorage.removeItem('mta_user');
        },
    },
});
