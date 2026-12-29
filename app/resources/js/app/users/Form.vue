<template>
    <section class="container-fluid px-0">
        <div class="d-flex justify-content-end mb-3">
            <RouterLink to="/app/users" class="btn btn-secondary">Voltar</RouterLink>
        </div>

        <form class="card" @submit.prevent="save">
            <div class="card-body">
                <div v-if="formError" class="alert alert-danger" role="alert">{{ formError }}</div>
                <div class="form-check form-switch mb-3">
                    <input
                        id="user-active"
                        v-model="form.active"
                        class="form-check-input"
                        type="checkbox"
                        role="switch"
                        :checked="form.active"
                    />
                    <label class="form-check-label" for="user-active">Ativo</label>
                </div>
                <div class="row">
                    <FormField label="Nome" for="user-name" :class="`col-md-6`">
                        <input
                            id="user-name"
                            v-model="form.name"
                            class="form-control"
                            :class="{ 'is-invalid': errors.name }"
                        />
                        <div v-if="errors.name" class="invalid-feedback">{{ errors.name[0] }}</div>
                    </FormField>
                    <FormField label="Email" for="user-email" :class="`col-md-6`">
                        <input
                            id="user-email"
                            v-model="form.email"
                            type="email"
                            class="form-control"
                            :class="{ 'is-invalid': errors.email }"
                        />
                        <div v-if="errors.email" class="invalid-feedback">{{ errors.email[0] }}</div>
                    </FormField>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end">
                <button type="submit" class="btn btn-success" :disabled="saving">Salvar</button>
            </div>
        </form>
    </section>
</template>

<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import FormField from '../../components/FormField.vue';

const clearUserData = { name: '', email: '', active: false };
const route = useRoute();
const isEditing = computed(() => route.params.id !== undefined);
const form = reactive(clearUserData);
const errors = ref({});
const formError = ref('');
const saving = ref(false);

async function loadUser() {
    if (!isEditing.value) {
        Object.assign(form, clearUserData);

        return;
    }

    const response = await window.api.request({ url: `/app/users/${route.params.id}`, method: 'GET' });

    if (response.responseStatus < 200 || response.responseStatus >= 300) {
        formError.value = response.message ?? 'Não foi possível carregar os dados do usuário.';

        return;
    }

    Object.assign(form, response.data ?? response);
}

async function save() {
    saving.value = true;
    errors.value = {};
    formError.value = '';

    const response = await window.api.request({
        url: isEditing.value ? `/app/users/${route.params.id}` : '/app/users',
        method: isEditing.value ? 'PUT' : 'POST',
        data: form,
    });

    saving.value = false;

    if (response.responseStatus === 422) {
        errors.value = response.errors ?? {};

        return;
    }

    if (response.responseStatus < 200 || response.responseStatus >= 300) {
        formError.value = response.message ?? 'Não foi possível salvar o usuário.';

        return;
    }

    if (response.redirect) {
        window.location.assign(response.redirect);
    }
}

watch(() => route.params.id, loadUser);
onMounted(loadUser);
</script>
