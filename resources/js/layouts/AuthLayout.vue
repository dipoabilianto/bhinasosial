<script setup>
import { computed, watch, ref, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useToast } from '@/composables/useToast';
import Toast from 'primevue/toast';

const { showSuccess, showError, showWarning } = useToast();
const flash = computed(() => usePage().props.flash);
const school = computed(() => usePage().props.school);
const appName = computed(() => usePage().props.appName);
const loginBg = computed(() => usePage().props.loginBackground);

const mounted = ref(false);

onMounted(() => {
    setTimeout(() => { mounted.value = true; }, 50);
});

const logoUrl = computed(() => {
    const logo = school.value?.logo;
    if (!logo) return null;
    if (logo.startsWith('http')) return logo;
    return `/storage/${logo}`;
});

const description = computed(() => school.value?.alamat || 'Sistem Informasi Akademik');

const bgStyle = computed(() => {
    const bg = loginBg.value;
    if (bg?.type === 'image' && bg?.image) {
        return {
            background: `linear-gradient(135deg, rgba(0,0,0,0.4), rgba(0,0,0,0.2)), url(${bg.image}) center/cover no-repeat`,
        };
    }
    const color = bg?.color || '#0f172a';
    return {
        background: `linear-gradient(135deg, ${color}, ${color}dd 50%, color-mix(in srgb, ${color} 80%, #6366f1) 100%)`,
    };
});

watch(flash, (val) => {
    if (val?.success) showSuccess(val.success);
    else if (val?.error) showError(val.error);
    else if (val?.warning) showWarning(val.warning);
}, { immediate: true });
</script>

<template>
    <div class="flex flex-col md:flex-row min-h-screen bg-surface">
        <div class="hidden md:flex md:w-[70%] relative items-center justify-center overflow-hidden"
             :style="bgStyle">
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-white/5 blur-3xl animate-auth-blob"></div>
                <div class="absolute -bottom-40 -left-20 w-80 h-80 rounded-full bg-white/5 blur-3xl animate-auth-blob animation-delay-2000"></div>
                <div class="absolute top-1/3 -left-16 w-64 h-64 rounded-full bg-white/[0.03] blur-2xl animate-auth-blob animation-delay-4000"></div>
            </div>

            <div class="absolute inset-0 opacity-[0.03]"
                 style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 60px 60px;">
            </div>

            <div class="relative z-10 flex flex-col min-h-screen px-8 py-12 text-center w-full">
                <div class="flex-1 flex flex-col items-center justify-center">
                    <div v-if="mounted"
                         class="flex flex-col items-center max-w-sm mx-auto animate-in fade-in slide-in-from-bottom-8 duration-700 fill-mode-both">
                        <img v-if="logoUrl"
                             :src="logoUrl"
                             :alt="appName"
                             class="h-20 w-auto mx-auto brightness-0 invert opacity-90 mb-8 drop-shadow-lg gpu">
                        <div v-else
                             class="inline-flex h-20 w-20 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/20 backdrop-blur-md mb-8 shadow-lg shadow-black/10 gpu">
                            <svg class="h-10 w-10 text-white/80" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.5c0-3.5 2-7.5 7.5-7.5s7.5 4 7.5 7c0 .8-.3 1.5-1.2 2H5.7c-.9-.5-1.2-1.2-1.2-2z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5.7 17.5c0 1.2 1.2 2.5 6.3 2.5s6.3-1.3 6.3-2.5" />
                            </svg>
                        </div>
                        <h1 class="text-4xl font-bold tracking-tight text-white drop-shadow-sm">{{ appName }}</h1>
                        <div class="mt-4 h-1 w-16 rounded-full bg-gradient-to-r from-white/0 via-white/30 to-white/0"></div>
                        <p class="mt-6 text-sm text-white/60 leading-relaxed max-w-xs">
                            {{ description }}
                        </p>
                    </div>
                </div>
                <div v-if="mounted"
                     class="flex flex-col items-center animate-in fade-in slide-in-from-bottom-4 duration-700 delay-200 fill-mode-both">
                    <div class="flex items-center gap-2 justify-center">
                        <div class="h-px w-8 bg-gradient-to-r from-transparent to-white/10"></div>
                        <span class="text-[10px] font-medium text-white/25 uppercase tracking-[0.2em]">Academic Management System</span>
                        <div class="h-px w-8 bg-gradient-to-l from-transparent to-white/10"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full md:w-[30%] flex items-center justify-center px-6 sm:px-8 py-8 relative">
            <div class="md:hidden absolute top-8 left-0 right-0 flex flex-col items-center px-8">
                <img v-if="logoUrl"
                     :src="logoUrl"
                     :alt="appName"
                     class="h-12 w-auto mx-auto opacity-90 mb-2">
                <h1 class="text-lg font-semibold text-color text-center">{{ appName }}</h1>
            </div>

            <div v-if="mounted"
                 class="w-full max-w-sm mx-auto animate-in fade-in slide-in-from-right-4 duration-500 delay-100 fill-mode-both">
                <div class="bg-surface-card rounded-2xl shadow-xl shadow-black/5 dark:shadow-black/20 ring-1 ring-black/5 dark:ring-white/5 p-8">
                    <div class="text-center mb-8">
                        <h2 class="text-xl font-semibold text-color">Selamat Datang</h2>
                        <p class="text-sm text-muted-color mt-1.5">Masukkan kredensial akun Anda</p>
                    </div>
                    <slot />
                </div>
            </div>
        </div>
    </div>
    <Toast position="top-right" />
</template>
