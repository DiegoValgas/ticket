<template>
    <AuthCard>
        <Title>{{ isReset ? 'Escolher nova senha' : 'Redefinir senha' }}</Title>

        <p class="text-body-secondary text-center mb-4">
            {{ isReset ? 'Digite e confirme sua nova senha.' : 'Informe seu e-mail para receber as instruções de redefinição de senha.' }}
        </p>

        <div v-if="message" class="alert alert-success" role="status">{{ message }}</div>
        <div v-if="errors.general" class="alert alert-danger" role="alert">{{ errors.general }}</div>

        <form @submit.prevent="submit">
            <FormField label="E-mail" for="email">
                <input
                    id="email"
                    v-model="form.email"
                    name="email"
                    type="email"
                    class="form-control"
                    autocomplete="email"
                    :readonly="isReset"
                    :class="{ 'is-invalid': errors.email }"
                />
                <div v-if="errors.email" class="invalid-feedback">{{ errors.email }}</div>
            </FormField>

            <template v-if="isReset">
                <FormField label="Nova senha" for="password">
                    <input
                        id="password"
                        v-model="form.password"
                        name="password"
                        type="password"
                        class="form-control"
                        autocomplete="new-password"
                        :class="{ 'is-invalid': errors.password }"
                    />
                    <div v-if="errors.password" class="invalid-feedback">{{ errors.password }}</div>
                </FormField>

                <FormField label="Confirmar nova senha" for="password_confirmation">
                    <input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        name="password_confirmation"
                        type="password"
                        class="form-control"
                        autocomplete="new-password"
                    />
                </FormField>
            </template>

            <button type="submit" class="btn btn-primary w-100" :disabled="submitting">
                {{ isReset ? 'Salvar nova senha' : 'Enviar instruções' }}
            </button>
        </form>

        <p class="text-center mb-0 mt-4">
            <RouterLink :to="{ name: 'login' }" class="link-primary text-decoration-none">Voltar para o login</RouterLink>
        </p>
    </AuthCard>
</template>

<script setup>
import { computed, reactive, ref } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import AuthCard from '../../components/AuthCard.vue';
import Title from './Title.vue';
import FormField from '../../components/FormField.vue';
import { assignApiErrors } from '../../core/errors.js';

const route = useRoute();
const isReset = computed(() => Boolean(route.params.token));
const form = reactive({
    email: route.query.email ?? '',
    token: route.params.token ?? '',
    password: '',
    password_confirmation: '',
});
const errors = reactive({});
const message = ref('');
const submitting = ref(false);

async function submit() {
    Object.keys(errors).forEach((key) => delete errors[key]);
    message.value = '';
    submitting.value = true;

    try {
        const response = await window.api.request({
            url: isReset.value ? '/auth/api/reset-password' : '/auth/api/forgot-password',
            method: 'POST',
            data: form
        });

        if (response.redirect) {
            window.location.assign(response.redirect);

            return;
        }

        if (response.success) {
            message.value = response.success;

            return;
        }

        assignApiErrors(errors, response.errors);
    } catch {
        errors.general = 'Não foi possível conectar ao servidor. Tente novamente.';
    } finally {
        submitting.value = false;
    }
}
</script>
