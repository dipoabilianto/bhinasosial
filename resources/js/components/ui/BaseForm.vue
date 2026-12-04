<script setup>
import Button from 'primevue/button';

defineProps({
    loading: { type: Boolean, default: false },
});

const emit = defineEmits(['submit']);
</script>

<template>
    <form @submit.prevent="emit('submit')" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
        <slot />
        <Button type="submit" label="Simpan" icon="pi pi-check" :loading="loading" />
    </form>
</template>
