import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import './core/base.js';
import AuthApp from './app/AuthApp.vue';
import Auth from './app/auth/Auth.vue';
import Register from './app/auth/Register.vue';
import ResetPassword from './app/auth/ResetPassword.vue';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/auth/login', name: 'login', component: Auth },
        { path: '/auth/register', name: 'register', component: Register },
        { path: '/auth/forgot-password', name: 'forgot-password', component: ResetPassword },
        { path: '/auth/reset-password/:token', name: 'password-reset', component: ResetPassword },
    ],
});

createApp(AuthApp).use(router).mount('#app');
