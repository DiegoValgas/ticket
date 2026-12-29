import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import { vMaska } from 'maska/vue';
import './core/base.js';
import App from './app/App.vue';
import List from './app/tickets/List.vue';
import TicketForm from './app/tickets/Form.vue';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: '/app/tickets',
            name: 'app.tickets.index',
            component: List,
            meta: { title: 'Ingressos' },
        },
        {
            path: '/app/tickets/create',
            name: 'app.tickets.create',
            component: TicketForm,
            meta: { title: 'Cadastrar ingresso' },
        },
        {
            path: '/app/tickets/:id(\\d+)',
            name: 'app.tickets.edit',
            component: TicketForm,
            meta: { title: 'Editar ingresso' },
        },
    ],
});

createApp(App)
    .directive('maska', vMaska)
    .use(router)
    .mount('#app');
