<script setup>
import { ref, onMounted } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { animate } from 'motion';
import Button from 'primevue/button';

const page = usePage();
const lockRef = ref(null);
const titleRef = ref(null);
const descRef = ref(null);
const actionsRef = ref(null);

const message = page.props?.errorMessage || 'Sepertinya kamu tidak memiliki izin untuk mengakses halaman ini.';
const appName = page.props?.appName || 'Bhina Sosial';

onMounted(() => {
    if (lockRef.value) {
        animate(lockRef.value,
            { y: [-60, 0], opacity: [0, 1], scale: [0.4, 1] },
            { type: 'spring', stiffness: 160, damping: 13, mass: 0.8 }
        );
    }
    if (titleRef.value) {
        animate(titleRef.value,
            { y: [30, 0], opacity: [0, 1] },
            { duration: 0.5, delay: 0.2 }
        );
    }
    if (descRef.value) {
        animate(descRef.value,
            { y: [20, 0], opacity: [0, 1] },
            { duration: 0.4, delay: 0.35 }
        );
    }
    if (actionsRef.value) {
        animate(actionsRef.value,
            { y: [30, 0], opacity: [0, 1] },
            { duration: 0.4, delay: 0.5 }
        );
    }
});
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-surface via-surface to-primary/5 p-6">
        <div class="w-full max-w-lg">
            <div class="bg-surface-card rounded-2xl border border-border shadow-xl px-10 py-14 text-center space-y-6">
                <!-- Illustration -->
                <div ref="lockRef" class="flex justify-center">
                    <svg width="180" height="180" viewBox="0 0 180 180" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Sparkle top-left -->
                        <path d="M38 35 L40 30 L42 35 L47 37 L42 39 L40 44 L38 39 L33 37Z"
                            fill="var(--p-primary-color)" opacity="0.3">
                            <animate attributeName="opacity" values="0.3;0.6;0.3" dur="3s" repeatCount="indefinite" />
                        </path>
                        <!-- Sparkle top-right -->
                        <path d="M138 28 L140 24 L142 28 L146 30 L142 32 L140 36 L138 32 L134 30Z"
                            fill="var(--p-primary-color)" opacity="0.2">
                            <animate attributeName="opacity" values="0.2;0.5;0.2" dur="2.5s" repeatCount="indefinite" />
                        </path>
                        <!-- Small dot left -->
                        <circle cx="28" cy="90" r="4" fill="var(--p-primary-color)" opacity="0.15">
                            <animate attributeName="opacity" values="0.15;0.4;0.15" dur="4s" repeatCount="indefinite" />
                        </circle>
                        <!-- Small dot right -->
                        <circle cx="152" cy="75" r="3" fill="var(--p-primary-color)" opacity="0.2">
                            <animate attributeName="opacity" values="0.2;0.5;0.2" dur="3.5s" repeatCount="indefinite" />
                        </circle>
                        <!-- Background circle -->
                        <circle cx="90" cy="88" r="55" fill="var(--p-primary-color)" fill-opacity="0.08" />
                        <!-- Shackle (handle) -->
                        <path d="M64 72 V56 C64 40 76 30 90 30 C104 30 116 40 116 56 V72"
                            stroke="var(--p-primary-color)" stroke-width="8" stroke-linecap="round" fill="none"
                            stroke-opacity="0.5" />
                        <!-- Lock body -->
                        <rect x="55" y="68" width="70" height="52" rx="12"
                            fill="var(--p-primary-color)" fill-opacity="0.12" />
                        <rect x="56" y="69" width="68" height="50" rx="11"
                            fill="var(--p-surface-card)" />
                        <rect x="56" y="69" width="68" height="50" rx="11"
                            stroke="var(--p-primary-color)" stroke-width="2" stroke-opacity="0.2" />
                        <!-- Keyhole -->
                        <circle cx="90" cy="96" r="6" fill="var(--p-primary-color)" fill-opacity="0.25" />
                        <rect x="87" y="98" width="6" height="10" rx="2" fill="var(--p-primary-color)" fill-opacity="0.25" />
                        <!-- Left eye -->
                        <ellipse cx="80" cy="84" rx="3" ry="3.5" fill="var(--p-text-color)" fill-opacity="0.4" />
                        <!-- Right eye -->
                        <ellipse cx="100" cy="84" rx="3" ry="3.5" fill="var(--p-text-color)" fill-opacity="0.4" />
                        <!-- Eyebrows (worried) -->
                        <line x1="76" y1="77" x2="84" y2="79" stroke="var(--p-text-color)" stroke-width="1.5"
                            stroke-linecap="round" stroke-opacity="0.3" />
                        <line x1="104" y1="77" x2="96" y2="79" stroke="var(--p-text-color)" stroke-width="1.5"
                            stroke-linecap="round" stroke-opacity="0.3" />
                        <!-- Small frown -->
                        <path d="M84 100 Q90 96 96 100" stroke="var(--p-text-color)" stroke-width="1.5"
                            stroke-linecap="round" fill="none" stroke-opacity="0.3" />
                        <!-- Blush left -->
                        <ellipse cx="75" cy="92" rx="5" ry="3" fill="var(--p-primary-color)" fill-opacity="0.08" />
                        <!-- Blush right -->
                        <ellipse cx="105" cy="92" rx="5" ry="3" fill="var(--p-primary-color)" fill-opacity="0.08" />
                    </svg>
                </div>

                <!-- Status Code -->
                <div ref="titleRef" class="space-y-2">
                    <h1 class="text-7xl font-bold text-primary">403</h1>
                    <h2 class="text-xl font-semibold">Akses Ditolak</h2>
                </div>

                <!-- Message -->
                <p ref="descRef" class="text-muted-color leading-relaxed max-w-sm mx-auto">
                    {{ message }}
                </p>

                <p class="text-sm text-muted-color">
                    Jika kamu merasa seharusnya bisa mengakses halaman ini,<br>
                    hubungi admin sekolah.
                </p>

                <!-- Actions -->
                <div ref="actionsRef" class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-4">
                    <Button label="Kembali ke Dashboard" icon="pi pi-arrow-left"
                        @click="router.visit('/dashboard')" class="w-full sm:w-auto" />
                    <Button label="Hubungi Admin" icon="pi pi-envelope" severity="secondary"
                        @click="router.visit('/school-profile')" class="w-full sm:w-auto" />
                </div>
            </div>

            <p class="text-center text-xs text-muted-color mt-6">
                {{ appName }} &mdash; Sistem Manajemen Sekolah
            </p>
        </div>
    </div>
</template>
