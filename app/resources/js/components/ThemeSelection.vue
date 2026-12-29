<template>
    <div class="theme-selection btn-group ms-auto">
        <button type="button" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Selecionar tema">
            <i :class="themeIcon" aria-hidden="true"></i>
        </button>

        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <button class="dropdown-item" type="button" @click="setTheme('dark')">
                    <i class="ph ph-moon"></i> Dark
                </button>
            </li>
            <li>
                <button class="dropdown-item" type="button" @click="setTheme('light')">
                    <i class="ph ph-sun"></i> Light
                </button>
            </li>
        </ul>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';

const storageKey = 'theme';
const theme = ref('dark');
const themeIcon = computed(() => theme.value === 'dark' ? 'ph ph-moon' : 'ph ph-sun');

function setTheme(value) {
    theme.value = value;
    document.documentElement.setAttribute('data-bs-theme', value);
    localStorage.setItem(storageKey, value);
}

onMounted(() => {
    const savedTheme = localStorage.getItem(storageKey);
    setTheme(savedTheme === 'light' || savedTheme === 'dark' ? savedTheme : 'dark');
});
</script>
