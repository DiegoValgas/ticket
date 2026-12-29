<template>
    <div class="mb-2">
        <div class="d-lg-flex flex-wrap align-items-start gap-2">
            <div class="d-flex gap-2">
                <div ref="dropdownRef" class="dropdown">
                    <button
                        type="button"
                        class="btn btn-sm dropdown-toggle"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        data-bs-auto-close="outside"
                    >
                        <i class="ph ph-funnel"></i> Filtros
                    </button>

                    <form
                        ref="formRef"
                        class="dropdown-menu p-4 w-auto filter-dropdown-menu"
                        @submit.prevent="applyFilters"
                    >
                        <slot></slot>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-secondary">Filtrar</button>
                            <button
                                v-if="Object.keys(appliedFilters).length"
                                type="button"
                                class="btn btn-link text-danger"
                                @click="clearFilters"
                            >
                                Limpar
                            </button>
                        </div>
                    </form>
                </div>

                <button
                    v-if="appliedFilterEntries.length"
                    class="btn btn-sm btn-secondary d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    :data-bs-target="`#${activeFiltersId}`"
                    aria-expanded="false"
                    :aria-controls="activeFiltersId"
                >
                    Filtros ativos
                </button>
            </div>

            <div v-if="appliedFilterEntries.length" :id="activeFiltersId" class="collapse d-lg-flex mt-2 mt-lg-0">
                <div class="d-flex w-100 flex-wrap align-items-start gap-2">
                    <div v-for="filter in appliedFilterEntries" :key="filter.key" class="active-filter input-group input-group-sm w-auto">
                        <input
                            type="text"
                            class="form-control flex-grow-0 w-auto"
                            :aria-label="`Filtro ativo: ${filter.label}`"
                            :value="`${filter.label}: ${filter.displayValue}`"
                            disabled
                        >
                        <button
                            class="btn btn-outline-danger"
                            type="button"
                            :aria-label="`Remover filtro de ${filter.label}`"
                            @click="removeFilter(filter.key)"
                        >
                            <i class="ph ph-x"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, getCurrentInstance, ref, useTemplateRef } from 'vue';
import { Dropdown } from 'bootstrap';

/**
 * Properties
 */
const props = defineProps({
    modelValue: {
        type: Object,
        default: () => ({}),
    },
    labels: {
        type: Object,
        default: () => ({}),
    },
    labelValues: {
        type: Object,
        default: () => ({}),
    },
});

/**
 * Constants statement
 */
const emit = defineEmits(['update:modelValue', 'apply']);
const instanceId = getCurrentInstance()?.uid ?? 'default';
const activeFiltersId = `active-filters-${instanceId}`;
const formRef = useTemplateRef('formRef');
const dropdownRef = useTemplateRef('dropdownRef');
const appliedFilters = ref({});
const appliedFilterEntries = computed(
    () => Object.entries(appliedFilters.value).map(([key, value]) => ({
        key,
        label: props.labels[key] ?? key,
        displayValue: props.labelValues[key]?.[value] ?? String(value),
    }))
);

function applyFilters() {
    const toggle = dropdownRef.value?.querySelector('[data-bs-toggle="dropdown"]');
    const data = new FormData(formRef.value);
    const dataObject = {};

    for (const [key, value] of data.entries()) {
        if (value !== '' && value !== null && value !== undefined) {
            if (key === 'order') {
                let order = value.split(':');

                appliedFilters.value['order'] = value;
                dataObject['order_by'] =  order[0];
                dataObject['order_direction'] = order[1];

                continue;
            }

            appliedFilters.value[key] = value;
            dataObject[key] = String(value);
        }
    }

    emit('update:modelValue', dataObject);
    emit('apply');
    Dropdown.getOrCreateInstance(toggle)?.hide();
}

function clearFilters() {
    formRef.value?.reset();
    appliedFilters.value = {};
    applyFilters();
}

/**
 * Remove filter action
 *
 * @param {String} key The applied filter key
 */
function removeFilter(key) {
    const field = document.querySelector(`[name="${key}"]`);

    field.value = '';
    delete appliedFilters.value[key];
    applyFilters();
}
</script>
