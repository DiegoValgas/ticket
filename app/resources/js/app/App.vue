<template>
    <div class="d-flex min-vh-100">
        <aside
            id="appSidebar"
            class="offcanvas-lg offcanvas-start bg-body-tertiary border-end"
            tabindex="-1"
            aria-labelledby="appSidebarLabel"
            style="--bs-offcanvas-width: 16rem"
        >
            <div class="offcanvas-header border-bottom">
                <h2 id="appSidebarLabel" class="offcanvas-title fs-5">Menu</h2>

                <button
                    class="btn-close d-lg-none"
                    type="button"
                    data-bs-dismiss="offcanvas"
                    data-bs-target="#appSidebar"
                    aria-controls="appSidebar"
                    aria-label="Fechar menu"
                ></button>
            </div>

            <nav class="offcanvas-body d-flex flex-column p-3" aria-label="Navegação principal">
                <div class="avatar-box d-flex align-items-center mb-4">
                    <button
                        class="avatar-edit p-0 border-0 bg-transparent me-2"
                        type="button"
                        aria-label="Alterar imagem de perfil"
                        @click="avatarModal?.show()"
                    >
                        <img
                            :src="avatarUrl || avatarImg"
                            class="img-thumbnail rounded-circle"
                            width="50"
                            height="50"
                            alt="Imagem de perfil"
                        >

                        <span class="avatar-edit-indicator" aria-hidden="true">
                            <i class="ph ph-pencil-simple"></i>
                        </span>
                    </button>

                    <div class="d-flex flex-column">
                        <h2 class="sidebar-username h6 mb-0">{{ userName }}</h2>

                        <a
                            class="link-light link-body-emphasis text-decoration-none"
                            href="/logout"
                        >
                            Sair <i class="ph ph-sign-out"></i>
                        </a>
                    </div>
                </div>

                <div class="navbar">
                    <ul class="sidebar-links navbar-nav flex-column w-100">
                        <li class="nav-item">
                            <a
                                class="nav-link"
                                href="/app"
                                :class="{ active: route.name === 'app.dashboard' }"
                            >
                                <i class="ph ph-squares-four me-1" aria-hidden="true"></i>
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link"
                                href="/app/tickets"
                                :class="{ active: route.name?.startsWith('app.tickets.') ?? false }"
                            >
                                <i class="ph ph-ticket me-1" aria-hidden="true"></i>
                                Ingressos
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link"
                                href="/app/users"
                                :class="{ active: route.name?.startsWith('app.users.') ?? false }"
                            >
                                <i class="ph ph-users-three me-1" aria-hidden="true"></i>
                                Usuários
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </aside>

        <main class="flex-grow-1 min-vw-0">
            <nav class="top-nav navbar justify-content-start bg-body-tertiary px-4">
                <button
                    class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#appSidebar"
                    aria-controls="appSidebar"
                    aria-label="Abrir menu de navegação"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>

                <span class="navbar-brand ms-3 ms-lg-0">{{ route.meta.title ?? '' }}</span>

                <ThemeSelection />
            </nav>

            <div class="p-3">
                <RouterView />
            </div>
        </main>
    </div>

    <LoadingOverlay />

    <ImageUploadModal
        ref="avatarModal"
        title="Alterar avatar"
        upload-url="/app/avatar"
        :width="400"
        :height="400"
        :fixed-aspect-ratio="true"
        @uploaded="avatarUploaded"
    />
</template>

<script setup>
import { RouterView, useRoute } from 'vue-router';
import LoadingOverlay from '../components/LoadingOverlay.vue';
import avatarImg from '@/public/images/avatar.svg';
import ThemeSelection from '../components/ThemeSelection.vue';
import ImageUploadModal from '../components/ImageUploadModal.vue';
import { ref } from 'vue';

const userName = document.querySelector('meta[name="user-name"]')?.content ?? '';
const route = useRoute();
const avatarUrl = ref(document.querySelector('meta[name="avatar-url"]')?.content ?? '');
const avatarModal = ref(null);

function avatarUploaded(response) {
    avatarUrl.value = `${response.url}?v=${Date.now()}`;
}
</script>
