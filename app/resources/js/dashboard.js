import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import './core/base.js';
import App from './app/App.vue';
import Dashboard from './app/dashboard/Dashboard.vue';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/app', name: 'app.dashboard', component: Dashboard, meta: { title: 'Dashboard' } },
    ],
});

createApp(App).use(router).mount('#app');
