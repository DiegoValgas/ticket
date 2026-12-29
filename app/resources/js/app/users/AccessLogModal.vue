<template>
    <div ref="element" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Acessos de {{ user?.name }}</h5>
                    <button type="button" class="btn-close" aria-label="Fechar" @click="hide"></button>
                </div>
                <div class="modal-body">
                    <Table>
                        <thead>
                            <tr>
                                <th scope="col">IP</th>
                                <th scope="col">Data/hora do acesso</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="log in logs" :key="log.id">
                                <td>{{ log.ip_address }}</td>
                                <td>{{ formatAccessTime(log.accessed_at) }}</td>
                            </tr>
                            <tr v-if="!logs.length">
                                <td colspan="2" class="text-center text-body-secondary py-4">Não há registros de acesso.</td>
                            </tr>
                        </tbody>
                    </Table>
                    <Pagination :pagination="pagination" @set-page="setPage" />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { Modal } from 'bootstrap';
import Pagination from '../../components/Pagination.vue';
import Table from '../../components/Table.vue';
import { Helper } from '../../core/helper.js';

const props = defineProps({
    user: { type: Object, default: null },
});

const element = ref(null);
const logs = ref([]);
const pagination = ref({});
const helper = new Helper();
let modal;
let page = 1;
let perPage = 10;

onMounted(() => { modal = new Modal(element.value); });
onBeforeUnmount(() => modal?.dispose());

async function show(user) {
    page = 1;
    perPage = 10;
    await load(user);
    modal?.show();
}

function hide() {
    modal?.hide();
}

async function load(user = props.user) {
    if (!user) return;

    const response = await window.api.request({
        url: `/app/users/${user.id}/access-log?${helper.buildUrl(page, perPage)}`,
        method: 'GET',
    });

    if (response.responseStatus < 200 || response.responseStatus >= 300) return;
    logs.value = response.data ?? [];
    pagination.value = response;
}

function setPage(pageNumber, perPageSize) {
    page = pageNumber;
    perPage = perPageSize;
    load();
}

function formatAccessTime(value) {
    return new Intl.DateTimeFormat('pt-BR', { dateStyle: 'short', timeStyle: 'medium' }).format(new Date(value));
}

defineExpose({ show, hide });
</script>
