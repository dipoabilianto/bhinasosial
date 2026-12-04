<script setup>
import { computed } from 'vue';
import { useLoading } from '@/composables/useLoading';

const props = defineProps({
    loading: { type: Boolean, default: undefined },
    empty: { type: Boolean, default: false },
    emptyMessage: { type: String, default: 'Tidak ada data' },
    title: { type: String, default: '' },
});

const { isLoading } = useLoading();
const activeLoading = computed(() => props.loading ?? isLoading.value);
</script>

<template>
    <div class="bg-surface-card rounded-xl border border-border overflow-hidden shadow-card">
        <div v-if="title" class="px-4 py-3 border-b border-border">
            <h3 class="font-semibold text-sm">{{ title }}</h3>
        </div>
        <div v-if="$slots.search" class="px-4 py-2.5 border-b border-border bg-surface/50">
            <slot name="search" />
        </div>
        <div v-if="activeLoading" class="p-8 text-center">
            <i class="pi pi-spin pi-spinner text-3xl text-primary"></i>
        </div>

        <div v-else-if="empty" class="p-8 text-center text-text-secondary">
            <i class="pi pi-inbox text-4xl mb-3 block"></i>
            <p>{{ emptyMessage }}</p>
        </div>

        <slot v-else />
    </div>
</template>
