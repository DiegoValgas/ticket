<template>
    <div v-if="pagination" class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <label class="form-label mb-0" :for="selectId">Itens por página</label>

            <select
                :id="selectId"
                class="form-select form-select-sm w-auto"
                :value="pagination.per_page"
                @change="$emit('set-page', 1, Number($event.target.value))"
            >
                <option v-for="size in pageSizes" :key="size" :value="size">{{ size }}</option>
            </select>
        </div>

        <small class="text-body-secondary">
            Exibindo {{ pagination.from ?? 0 }}-{{ pagination.to ?? 0 }} de {{ pagination.total }} registros
        </small>

        <nav aria-label="Paginação de usuários">
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item" :class="{ disabled: !pagination.prev_page_url }">
                    <button
                        class="page-link"
                        :disabled="!pagination.prev_page_url"
                        aria-label="Página anterior"
                        @click="$emit('set-page', pagination.current_page - 1, pagination.per_page)"
                    >
                        <i class="ph ph-caret-left" aria-hidden="true"></i>
                    </button>
                </li>

                <li v-for="page in pages" :key="page" class="page-item" :class="{ active: page === pagination.current_page }">
                    <button
                        class="page-link"
                        :aria-current="page === pagination.current_page ? 'page' : undefined"
                        @click="$emit('set-page', page, pagination.per_page)"
                    >
                        {{ page }}
                    </button>
                </li>

                <li class="page-item" :class="{ disabled: !pagination.next_page_url }">
                    <button
                        class="page-link"
                        :disabled="!pagination.next_page_url"
                        aria-label="Próxima página"
                        @click="$emit('set-page', pagination.current_page + 1, pagination.per_page)"
                    >
                        <i class="ph ph-caret-right" aria-hidden="true"></i>
                    </button>
                </li>
            </ul>
        </nav>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({ pagination: { type: Object, default: null } });
const pageSizes = [10, 20, 50, 100];
const selectId = `pagination-size-${Math.random().toString(36).slice(2)}`;
const pages = computed(() => {
    if (!props.pagination) {
        return [];
    }

    const current = props.pagination.current_page;
    const last = props.pagination.last_page;
    const start = Math.max(1, Math.min(current - 2, last - 4));

    return Array.from({ length: Math.max(0, Math.min(5, last)) }, (_, index) => start + index);
});
defineEmits(['set-page']);
</script>
