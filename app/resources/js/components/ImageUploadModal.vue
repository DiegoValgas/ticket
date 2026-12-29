<template>
    <div ref="element" class="modal fade image-upload-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ title }}</h5>

                    <button
                        class="btn-close"
                        type="button"
                        data-bs-dismiss="modal"
                        aria-label="Fechar"
                    ></button>
                </div>

                <div class="modal-body">
                    <label class="form-label" :for="inputId">Selecionar imagem</label>

                    <input
                        :id="inputId"
                        class="form-control mb-3"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        @change="selectImage"
                    >

                    <div v-if="imageUrl" ref="stage" class="crop-stage" @pointerdown="startPointer">
                        <img
                            ref="image"
                            :src="imageUrl"
                            alt="Imagem para recortar"
                            class="crop-image"
                            @load="initializeCrop"
                        >

                        <div
                            v-if="crop.width"
                            class="crop-selection"
                            :class="{ 'crop-selection-fixed': fixedAspectRatio }"
                            :style="cropStyle"
                        >
                            <span class="crop-handle" aria-hidden="true"></span>
                        </div>
                    </div>

                    <p v-if="imageUrl" class="form-text mb-0">
                        Arraste a seleção para posicioná-la. Use o canto inferior direito para
                        redimensionar.
                    </p>

                    <div v-if="error" class="alert alert-danger mt-3 mb-0" role="alert">
                        {{ error }}
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button
                        class="btn btn-primary"
                        type="button"
                        :disabled="!imageUrl || uploading"
                        @click="upload"
                    >
                        {{ uploading ? 'Enviando…' : 'Enviar imagem' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Modal } from 'bootstrap';

const props = defineProps({
    title: { type: String, default: 'Enviar imagem' },
    uploadUrl: { type: String, required: true },
    width: { type: Number, default: 400 },
    height: { type: Number, default: 400 },
    fixedAspectRatio: { type: Boolean, default: true },
});
const emit = defineEmits(['uploaded']);
const element = ref(null);
const stage = ref(null);
const image = ref(null);
const imageUrl = ref('');
const selectedFile = ref(null);
const crop = ref({ x: 0, y: 0, width: 0, height: 0 });
const uploading = ref(false);
const error = ref('');
const inputId = `image-upload-${Math.random().toString(36).slice(2)}`;
const cropStyle = computed(() => ({
    left: `${crop.value.x}px`,
    top: `${crop.value.y}px`,
    width: `${crop.value.width}px`,
    height: `${crop.value.height}px`,
}));
let modal;
let pointer = null;
let previousUrl = '';

function show() {
    error.value = '';
    modal?.show();
}

/**
 * @param event The event target
 */
function selectImage(event) {
    const file = event.target.files?.[0];

    if (!file) {
        return;
    }

    if (previousUrl) {
        URL.revokeObjectURL(previousUrl);
    }

    selectedFile.value = file;
    event.target.value = '';
    previousUrl = URL.createObjectURL(file);
    imageUrl.value = previousUrl;
    crop.value = { x: 0, y: 0, width: 0, height: 0 };
    error.value = '';
}

function initializeCrop() {
    if (!image.value) {
        return;
    }

    const scale = image.value.clientWidth / image.value.naturalWidth;
    const width = Math.min(props.width * scale, image.value.clientWidth);
    const height = Math.min(props.height * scale, image.value.clientHeight);

    crop.value = {
        x: (image.value.clientWidth - width) / 2,
        y: (image.value.clientHeight - height) / 2,
        width,
        height,
    };
}

/**
 * @param event The event target
 */
function startPointer(event) {
    if (!crop.value.width) {
        return;
    }

    const bounds = image.value.getBoundingClientRect();
    const x = event.clientX - bounds.left;
    const y = event.clientY - bounds.top;
    const nearHandle = x >= crop.value.x + crop.value.width - 24
        && y >= crop.value.y + crop.value.height - 24;
    const inside = x >= crop.value.x
        && x <= crop.value.x + crop.value.width
        && y >= crop.value.y
        && y <= crop.value.y + crop.value.height;

    if (!nearHandle && !inside) {
        return;
    }

    pointer = {
        mode: nearHandle ? 'resize' : 'move',
        clientX: event.clientX,
        clientY: event.clientY,
        ...crop.value
    };
    window.addEventListener('pointermove', movePointer);
    window.addEventListener('pointerup', stopPointer, { once: true });
    event.preventDefault();
}

/**
 * @param event The event target
 */
function movePointer(event) {
    if (!pointer) {
        return;
    }

    const bounds = image.value.getBoundingClientRect();
    const dx = event.clientX - pointer.clientX;
    const dy = event.clientY - pointer.clientY;

    if (pointer.mode === 'move') {
        crop.value.x = Math.min(Math.max(0, pointer.x + dx), bounds.width - crop.value.width);
        crop.value.y = Math.min(Math.max(0, pointer.y + dy), bounds.height - crop.value.height);
        return;
    }

    let width = Math.min(Math.max(32, pointer.width + dx), bounds.width - pointer.x);
    let height = Math.min(Math.max(32, pointer.height + dy), bounds.height - pointer.y);

    if (props.fixedAspectRatio) {
        const ratio = props.width / props.height;

        if (Math.abs(dx) >= Math.abs(dy)) {
            height = width / ratio;
        } else {
            width = height * ratio;
        }

        const factor = Math.min(
            1,
            (bounds.width - pointer.x) / width, (bounds.height - pointer.y) / height
        );

        width *= factor;
        height *= factor;
    }

    crop.value.width = width;
    crop.value.height = height;
}

function stopPointer() {
    pointer = null;
    window.removeEventListener('pointermove', movePointer);
}

async function upload() {
    if (!selectedFile.value || !image.value || uploading.value) {
        return;
    }

    uploading.value = true;
    error.value = '';

    try {
        const scaleX = image.value.naturalWidth / image.value.clientWidth;
        const scaleY = image.value.naturalHeight / image.value.clientHeight;
        const cropX = Math.round(crop.value.x * scaleX);
        const cropY = Math.round(crop.value.y * scaleY);
        const data = new FormData();
        const metadata = {
            original_width: image.value.naturalWidth,
            original_height: image.value.naturalHeight,
            crop_x: cropX,
            crop_y: cropY,
            crop_width: Math.min(
                image.value.naturalWidth - cropX,
                Math.max(1, Math.round(crop.value.width * scaleX))
            ),
            crop_height: Math.min(
                image.value.naturalHeight - cropY,
                Math.max(1, Math.round(crop.value.height * scaleY))
            ),
        };

        data.append('image', selectedFile.value);

        for (const [key, value] of Object.entries(metadata)) {
            data.append(`metadata[${key}]`, String(value));
        }

        const response = await window.api.request({ url: props.uploadUrl, method: 'POST', data });

        if (response.responseStatus >= 400) {
            throw new Error(
                response.errors?.metadata?.[0]
                    ?? response.errors?.image?.[0]
                    ?? response.errors?.general
                    ?? 'Não foi possível enviar a imagem.'
            );
        }

        emit('uploaded', response);
        modal?.hide();
    } catch (exception) {
        error.value = exception.message;
    } finally {
        uploading.value = false;
    }
}

defineExpose({ show });
onMounted(() => { modal = new Modal(element.value); });
onBeforeUnmount(() => {
    modal?.dispose();
    if (previousUrl) URL.revokeObjectURL(previousUrl);
});
</script>
