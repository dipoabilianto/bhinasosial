<script setup>
import Dialog from 'primevue/dialog';

defineProps({
    visible: { type: Boolean, default: false },
    title: String,
    closable: { type: Boolean, default: true },
});

const emit = defineEmits(['close']);
</script>

<template>
    <Dialog
        :visible="visible"
        :header="title"
        :closable="closable"
        :modal="true"
        @update:visible="(val) => { if (!val) emit('close') }"
    >
        <slot />
    </Dialog>
</template>
