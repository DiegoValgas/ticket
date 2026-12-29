<template>
    <section>
        <Filters
            v-model="filters"
            :labels="filterLabels"
            :labelValues="labelValues"
            @apply="applyFilter"
        >
            <FormField label="Nome" for="user-filter-name">
                <input id="user-filter-name" type="text" name="name" class="form-control" />
            </FormField>
            <FormField label="Email" for="user-filter-email">
                <input id="user-filter-email" type="text" name="email" class="form-control" />
            </FormField>
            <FormField label="Status" for="user-filter-active">
                <select id="user-filter-active" name="active" class="form-select">
                    <option value=""></option>
                    <option v-for="(statusLabel, statusValue) in statusList" :value="statusValue">{{ statusLabel }}</option>
                </select>
            </FormField>
            <FormField label="Ordenação" for="user-filter-order">
                <select id="user-filter-order" name="order" class="form-select">
                    <option value=""></option>
                    <option v-for="(orderLabel, orderValue) in orderList" :value="orderValue">{{ orderLabel }}</option>
                </select>
            </FormField>
        </Filters>

        <div class="d-flex justify-content-end mb-2">
            <RouterLink to="/app/users/create" class="btn btn-outline-success">
                <i class="ph ph-plus"></i> Adicionar registro
            </RouterLink>
        </div>

        <Table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Email</th>
                    <th scope="col">Status</th>
                    <th scope="col">&nbsp;</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="user in users" :key="user.id">
                    <th scope="row">{{ user.id }}</th>
                    <td>{{ user.name }}</td>
                    <td>{{ user.email }}</td>
                    <td>
                        <i
                            :class="user.active ? 'ph ph-check-circle text-success' : 'ph ph-x-circle text-danger'"
                            :aria-label="user.active ? 'Ativo' : 'Inativo'"
                            :title="user.active ? 'Ativo' : 'Inativo'"
                        ></i>
                    </td>
                    <td class="text-end">
                        <div class="dropdown">
                            <button
                                class="btn btn-sm btn-outline-secondary border-0"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                :aria-label="`Ações para ${user.name}`"
                            >
                                <i class="ph ph-dots-three-outline-vertical" aria-hidden="true"></i>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <RouterLink class="dropdown-item" :to="`/app/users/${user.id}`">
                                        <i class="ph ph-note-pencil"></i> Editar
                                    </RouterLink>
                                </li>
                                <li>
                                    <button class="dropdown-item" type="button" @click="showAccessLog(user)">
                                        <i class="ph ph-clock-counter-clockwise"></i> Histórico de acessos
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item text-danger" type="button" @click="confirmDelete(user)">
                                        <i class="ph ph-trash"></i> Excluir
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                <tr v-if="!users.length">
                    <td colspan="5" class="text-center text-body-secondary py-4">Nenhum usuário encontrado.</td>
                </tr>
            </tbody>
        </Table>

        <Pagination :pagination="pagination" @set-page="setPage" />

        <AccessLogModal ref="accessLogModal" :user="accessLogUser" />

        <ConfirmationModal
            ref="deleteModal"
            title="Excluir usuário"
            :message="`Deseja realmente excluir ${selectedUser?.name ?? 'este usuário'}?`"
            confirm-text="Excluir"
            cancel-text="Manter usuário"
            confirm-class="btn-danger"
            @confirm="deleteUser"
        />
    </section>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { RouterLink } from 'vue-router';
import { Helper } from '../../core/helper.js';
import Pagination from '../../components/Pagination.vue';
import FormField from '../../components/FormField.vue';
import Filters from '../../components/Filters.vue';
import Table from '../../components/Table.vue';
import ConfirmationModal from '../../components/ConfirmationModal.vue';
import AccessLogModal from './AccessLogModal.vue';

const helper = new Helper();
const users = ref([]);
const deleteModal = ref(null);
const selectedUser = ref(null);
const accessLogModal = ref(null);
const accessLogUser = ref(null);
const pagination = ref({});
const page = ref(1);
const per_page = ref(10);
const filters = ref({});
const filterLabels = { name: 'Nome', email: 'Email', active: 'Status', order: 'Ordem' };
const statusList = { '1': 'Ativo', '0': 'Inativo' }
const orderList = {
    'id:asc': 'ID crescente',
    'id:desc': 'ID decrescente',
    'name:asc': 'Nome crescente',
    'name:desc': 'Nome decrescente',
};
const labelValues = { active: statusList, order: orderList };

async function loadUsers() {
    const response = await window.api.request({
        url: `/app/users?${helper.buildUrl(page.value, per_page.value, filters.value)}`,
        method: 'GET'
    });

    if (response.responseStatus < 200 || response.responseStatus >= 300) {
        return;
    }

    users.value = response.data ?? [];
    pagination.value = response;
}

function applyFilter() {
    page.value = 1;
    loadUsers();
}

function setPage(pageNumber, perPageSize) {
    page.value = pageNumber;
    per_page.value = perPageSize;
    loadUsers();
}

function confirmDelete(user) {
    selectedUser.value = user;
    deleteModal.value?.show();
}

function showAccessLog(user) {
    accessLogUser.value = user;
    accessLogModal.value?.show(user);
}

async function deleteUser() {
    if (!selectedUser.value) {
        return;
    }

    const response = await window.api.request({ url: `/app/users/${selectedUser.value.id}`, method: 'DELETE' });

    if (response.responseStatus >= 200 && response.responseStatus < 300) {
        loadUsers();
    }
}

onMounted(() => loadUsers());
</script>
