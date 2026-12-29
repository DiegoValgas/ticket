import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import './core/base.js';
import App from './app/App.vue';
import List from './app/users/List.vue';
import UserForm from './app/users/Form.vue';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/app/users', name: 'app.users.index', component: List, meta: { title: 'Usuários' } },
        { path: '/app/users/create', name: 'app.users.create', component: UserForm, meta: { title: 'Cadastrar usuário' } },
        { path: '/app/users/:id(\\d+)', name: 'app.users.edit', component: UserForm, meta: { title: 'Editar usuário' } },
    ],
});

createApp(App).use(router).mount('#app');
