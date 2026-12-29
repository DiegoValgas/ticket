<template>
    <AuthCard>
        <Title>Criar conta</Title>

        <div v-if="errors.general" class="alert alert-danger" role="alert">{{ errors.general }}</div>

        <form @submit.prevent="register">
            <FormField label="Nome" for="name">
                <input
                    id="name"
                    v-model="form.name"
                    name="name"
                    type="text"
                    class="form-control"
                    autocomplete="name"
                    :class="{ 'is-invalid': errors.name }"
                />
                <div v-if="errors.name" class="invalid-feedback">{{ errors.name }}</div>
            </FormField>

            <FormField label="E-mail" for="email">
                <input
                    id="email"
                    v-model="form.email"
                    name="email"
                    type="email"
                    class="form-control"
                    autocomplete="email"
                    :class="{ 'is-invalid': errors.email }"
                />
                <div v-if="errors.email" class="invalid-feedback">{{ errors.email }}</div>
            </FormField>

            <FormField label="Senha" for="password">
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

            <FormField label="Confirmar senha" for="password_confirmation">
                <input
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    name="password_confirmation"
                    type="password"
                    class="form-control"
                    autocomplete="new-password"
                />
            </FormField>

            <button type="submit" class="btn btn-primary w-100" :disabled="submitting">Criar conta</button>
        </form>

        <p class="text-center text-body-secondary mb-0 mt-4">
            Já tem uma conta?
            <RouterLink :to="{ name: 'login' }" class="link-primary text-decoration-none">Entrar</RouterLink>
        </p>
    </AuthCard>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { RouterLink } from 'vue-router';
import AuthCard from '../../components/AuthCard.vue';
import Title from './Title.vue';
import FormField from '../../components/FormField.vue';
import { assignApiErrors } from '../../core/errors.js';

const form = reactive({ name: '', email: '', password: '', password_confirmation: '' });
const errors = reactive({});
const submitting = ref(false);

async function register() {
    Object.keys(errors).forEach((key) => delete errors[key]);
    submitting.value = true;

    try {
        const response = await window.api.request({
            url: '/auth/api/register',
            method: 'POST',
            data: form
        });

        if (response.redirect) {
            window.location.assign(response.redirect);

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
