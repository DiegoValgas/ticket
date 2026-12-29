<template>
    <section class="container-fluid px-0">
        <div class="d-flex justify-content-end mb-3">
            <RouterLink to="/app/tickets" class="btn btn-secondary">Voltar</RouterLink>
        </div>

        <form class="card" @submit.prevent="save">
            <div class="card-body">
                <div v-if="formError" class="alert alert-danger" role="alert">
                    {{ formError }}
                </div>
                <FormField label="Título" for="ticket-title">
                    <input
                        id="ticket-title"
                        v-model="form.title"
                        class="form-control"
                        :class="{ 'is-invalid': errors.title }"
                    />
                    <div v-if="errors.title" class="invalid-feedback">
                        {{ errors.title[0] }}
                    </div>
                </FormField>
                <FormField label="Descrição" for="ticket-description">
                    <textarea
                        id="ticket-description"
                        v-model="form.description"
                        class="form-control"
                        :class="{ 'is-invalid': errors.description }"
                    ></textarea>
                    <div v-if="errors.description" class="invalid-feedback">
                        {{ errors.description[0] }}
                    </div>
                </FormField>
                <FormField label="Valor (R$)" for="ticket-price">
                    <div class="input-group">
                        <span class="input-group-text">R$</span>
                        <input
                            id="ticket-price"
                            :value="priceDisplay"
                            v-maska="priceMask"
                            type="text"
                            inputmode="decimal"
                            class="form-control"
                            :class="{ 'is-invalid': errors.price }"
                            @maska="updatePrice"
                        />
                    </div>
                    <div v-if="errors.price" class="invalid-feedback">
                        {{ errors.price[0] }}
                    </div>
                </FormField>
            </div>
            <div class="card-footer d-flex justify-content-end">
                <button type="submit" class="btn btn-success" :disabled="saving">
                    Salvar
                </button>
            </div>
        </form>
    </section>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import FormField from '../../components/FormField.vue';

const route = useRoute();
const editing = computed(() => route.params.id !== undefined);
const form = reactive({ title: '', description: '', price: '' });
const priceDisplay = ref('');
const priceMask = { number: { locale: 'pt-BR', fraction: 2, unsigned: true } };
const errors = ref({});
const formError = ref('');
const saving = ref(false);

function updatePrice(event) {
    const value = event.detail.unmasked;

    priceDisplay.value = event.detail.masked;
    form.price = value ? Number(value) : '';
}

async function load() {
    if (!editing.value) {
        return;
    }

    const response = await window.api.request({
        url: `/app/tickets/${route.params.id}`,
        method: 'GET',
    });

    if (response.responseStatus < 200 || response.responseStatus >= 300) {
        formError.value = response.message ?? 'Não foi possível carregar o ingresso.';

        return;
    }

    Object.assign(form, response.data ?? response);
    priceDisplay.value = Number(form.price).toLocaleString('pt-BR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
}

async function save() {
    saving.value = true;
    errors.value = {};
    formError.value = '';

    const response = await window.api.request({
        url: editing.value ? `/app/tickets/${route.params.id}` : '/app/tickets',
        method: editing.value ? 'PUT' : 'POST',
        data: form,
    });

    saving.value = false;

    if (response.responseStatus === 422) {
        errors.value = response.errors ?? {};

        return;
    }

    if (response.responseStatus < 200 || response.responseStatus >= 300) {
        formError.value = response.message ?? 'Não foi possível salvar o ingresso.';

        return;
    }

    if (response.redirect) {
        window.location.assign(response.redirect);
    }
}

onMounted(load);
</script>
