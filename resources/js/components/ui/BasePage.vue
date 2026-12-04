<script setup>
import { router } from '@inertiajs/vue3';
import Button from 'primevue/button';

defineProps({
    title: String,
    backUrl: { type: String, default: null },
});
</script>

<template>
    <div>
        <div class="mb-6 flex items-center gap-3">
            <Button v-if="backUrl" icon="pi pi-arrow-left" severity="secondary" text @click="router.get(backUrl)" />
            <h1 class="text-2xl font-bold">{{ title }}</h1>
        </div>
        <slot />
    </div>
</template>
