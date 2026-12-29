<template>
    <AuthCard>
        <Title>Entrar</Title>

        <div v-if="errors.general" class="alert alert-danger" role="alert">{{ errors.general }}</div>

        <form @submit.prevent="login">
            <FormField label="E-mail" for="email">
                <input
                    class="form-control"
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="email"
                    v-model="form.email"
                    :class="{ 'is-invalid': errors.email }"
                />
                <div v-if="errors.email" class="invalid-feedback">{{ errors.email }}</div>
            </FormField>

            <FormField label="Senha" for="password">
                <input
                    class="form-control"
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    v-model="form.password"
                    :class="{ 'is-invalid': errors.password }"
                />
                <div v-if="errors.password" class="invalid-feedback">{{ errors.password }}</div>
            </FormField>

            <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
                <div class="form-check">
                    <input id="remember" v-model="form.remember" name="remember" type="checkbox" class="form-check-input">
                    <label for="remember" class="form-check-label">Manter logado</label>
                </div>
                <RouterLink :to="{ name: 'forgot-password' }" class="link-primary text-decoration-none">Esqueci minha senha</RouterLink>
            </div>

            <button type="submit" class="btn btn-primary w-100" :disabled="submitting">Entrar</button>
        </form>

        <p class="text-center text-body-secondary mb-0 mt-4">
            Ainda não tem conta?
            <RouterLink :to="{ name: 'register' }" class="link-primary text-decoration-none">Criar conta</RouterLink>
        </p>
    </AuthCard>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { RouterLink } from 'vue-router';
import AuthCard from '../../components/AuthCard.vue';
import FormField from '../../components/FormField.vue';
import Title from './Title.vue';
import { assignApiErrors } from '../../core/errors.js';

const form = reactive({ email: '', password: '', remember: false });
const errors = reactive({});
const submitting = ref(false);

/**
 * Handle login action.
 */
async function login() {
    Object.keys(errors).forEach((key) => delete errors[key]);
    submitting.value = true;

    try {
        const response = await window.api.request({
            url: '/auth/api/login',
            method: 'POST',
            data: form,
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
