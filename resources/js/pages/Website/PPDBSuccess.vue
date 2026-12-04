<script setup>
import WebsiteLayout from '@/layouts/WebsiteLayout.vue';
import Button from 'primevue/button';
import { router } from '@inertiajs/vue3';

defineOptions({ layout: WebsiteLayout });
</script>

<template>
    <div class="max-w-lg mx-auto px-4 py-20 text-center">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="pi pi-check-circle text-4xl text-green-600"></i>
        </div>
        <h1 class="text-2xl font-bold mb-3">Pendaftaran Berhasil!</h1>
        <p class="text-text-secondary mb-8">
            Data pendaftaran Anda telah kami terima. Silakan cek email/telepon untuk informasi selanjutnya.
        </p>
        <div class="flex justify-center gap-3">
            <Button label="Kembali ke Beranda" severity="secondary" @click="router.get('/')" />
        </div>
    </div>
</template>
