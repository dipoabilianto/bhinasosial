<script setup>
defineProps({
    message: { type: String, default: 'Memuat data...' },
});
</script>

<template>
    <div class="flex flex-col items-center justify-center py-16 text-center">
        <i class="pi pi-spin pi-spinner text-4xl text-primary mb-3"></i>
        <p class="text-text-secondary">{{ message }}</p>
    </div>
</template>
