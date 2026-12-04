<script setup>
defineProps({
    title: { type: String, default: 'Tidak ada data' },
    description: String,
    icon: { type: String, default: 'pi pi-inbox' },
});
</script>

<template>
    <div class="flex flex-col items-center justify-center py-16 text-center">
        <i :class="['text-6xl text-text-secondary mb-4', icon]"></i>
        <h3 class="text-lg font-semibold mb-1">{{ title }}</h3>
        <p v-if="description" class="text-text-secondary mb-4">{{ description }}</p>
        <slot />
    </div>
</template>
