<template>
    <RouterView />
    <LoadingOverlay />
</template>

<script setup>
import { RouterView } from 'vue-router';
import LoadingOverlay from '../components/LoadingOverlay.vue';
</script>
