<template>
    <div ref="element" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ title }}</h5>
                    <button type="button" class="btn-close" aria-label="Fechar" @click="hide"></button>
                </div>
                <div class="modal-body">{{ message }}</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" @click="hide">{{ cancelText }}</button>
                    <button type="button" class="btn" :class="confirmClass" @click="confirm">{{ confirmText }}</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { Modal } from 'bootstrap';

const props = defineProps({
    title: { type: String, default: 'Confirmar ação' },
    message: { type: String, default: 'Deseja realmente continuar?' },
    confirmText: { type: String, default: 'Confirmar' },
    cancelText: { type: String, default: 'Cancelar' },
    confirmClass: { type: String, default: 'btn-primary' },
});
const emit = defineEmits(['confirm', 'cancel']);
const element = ref(null);
let modal;

onMounted(() => { modal = new Modal(element.value); });
onBeforeUnmount(() => modal?.dispose());

function show() {
    modal?.show();
}

function hide() {
    modal?.hide();
}

function confirm() {
    emit('confirm'); hide();
}

defineExpose({ show, hide });
</script>
