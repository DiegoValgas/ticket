<template>
    <div
        v-if="loading"
        class="loading-dialog position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
        role="status"
        aria-live="polite"
        aria-label="Carregando"
    >
        <span class="spinner-border text-primary" aria-hidden="true"></span>
    </div>
</template>

<script setup>
import { onMounted, onUnmounted, ref } from 'vue';

const loading = ref(false);
const handleLoading = (event) => {
    loading.value = event.detail;
};

onMounted(() => window.addEventListener('api:loading', handleLoading));
onUnmounted(() => window.removeEventListener('api:loading', handleLoading));
</script>
