<script setup>
import Button from 'primevue/button';

defineProps({
    title: { type: String, default: 'Terjadi Kesalahan' },
    message: String,
    icon: { type: String, default: 'pi pi-exclamation-triangle' },
});

defineEmits(['retry']);
</script>

<template>
    <div class="flex flex-col items-center justify-center py-16 text-center">
        <i :class="['text-6xl text-red-400 mb-4', icon]"></i>
        <h3 class="text-lg font-semibold mb-1">{{ title }}</h3>
        <p v-if="message" class="text-text-secondary mb-4">{{ message }}</p>
        <slot name="retry">
            <Button label="Coba Lagi" icon="pi pi-refresh" @click="$emit('retry')" />
        </slot>
    </div>
</template>
