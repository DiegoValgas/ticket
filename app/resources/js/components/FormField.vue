<template>
    <div class="mb-3">
        <label v-if="label" :for="for" class="form-label">{{ label }}</label>
        <slot></slot>
    </div>
</template>

<script setup>
const props = defineProps({
    label: {
        type: String,
        default: ''
    },
    for: {
        type: String,
        default: ''
    },
});
</script>
