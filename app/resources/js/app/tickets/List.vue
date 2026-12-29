<template>
    <section>
        <div v-if="error" class="alert alert-danger" role="alert">
            {{ error }}
        </div>
        <div class="d-flex justify-content-end mb-2">
            <RouterLink to="/app/tickets/create" class="btn btn-outline-success">
                <i class="ph ph-plus"></i> Adicionar ingresso
            </RouterLink>
        </div>

        <Table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Título</th>
                    <th scope="col">Valor</th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="ticket in tickets" :key="ticket.id">
                    <th scope="row">{{ ticket.id }}</th>
                    <td>{{ ticket.title }}</td>
                    <td>{{ money(ticket.price / 100) }}</td>
                    <td class="text-end">
                        <div class="dropdown">
                            <button
                                class="btn btn-sm btn-outline-secondary border-0"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                :aria-label="`Ações para ${ticket.title}`"
                            >
                                <i
                                    class="ph ph-dots-three-outline-vertical"
                                    aria-hidden="true"
                                ></i>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <RouterLink
                                        class="dropdown-item"
                                        :to="`/app/tickets/${ticket.id}`"
                                    >
                                        <i class="ph ph-note-pencil"></i> Editar
                                    </RouterLink>
                                </li>
                                <li>
                                    <button
                                        class="dropdown-item text-danger"
                                        type="button"
                                        @click="remove(ticket)"
                                    >
                                        <i class="ph ph-trash"></i> Excluir
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                <tr v-if="!tickets.length">
                    <td colspan="4" class="text-center py-4">
                        Nenhum ingresso encontrado.
                    </td>
                </tr>
            </tbody>
        </Table>
        <Pagination :pagination="pagination" @set-page="setPage" />
    </section>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { RouterLink } from 'vue-router';
import Table from '../../components/Table.vue';
import Pagination from '../../components/Pagination.vue';

const tickets = ref([]);
const pagination = ref({});
const error = ref('');
const page = ref(1);
const perPage = ref(10);

const money = (value) => new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL',
}).format(value);

async function load() {
    const response = await window.api.request({
        url: `/app/tickets?page=${page.value}&per_page=${perPage.value}`,
        method: 'GET',
    });

    if (response.responseStatus < 200 || response.responseStatus >= 300) {
        error.value = response.message ?? 'Não foi possível carregar os ingressos.';

        return;
    }

    tickets.value = response.data ?? [];
    pagination.value = response;
}

function setPage(number, size) {
    page.value = number;
    perPage.value = size;

    load();
}

async function remove(ticket) {
    if (!window.confirm(`Excluir o ingresso “${ticket.title}”?`)) {
        return;
    }

    const response = await window.api.request({
        url: `/app/tickets/${ticket.id}`,
        method: 'DELETE',
    });

    if (response.responseStatus >= 200 && response.responseStatus < 300) {
        load();

        return;
    }

    error.value = response.message ?? 'Não foi possível excluir o ingresso.';
}

onMounted(load);
</script>
