<script setup>
import WebsiteLayout from '@/layouts/WebsiteLayout.vue';

defineOptions({ layout: WebsiteLayout });

defineProps({
    downloads: Array,
    grouped: Object,
});

const formatUkuran = (bytes) => {
    if (!bytes) return '-';
    const mb = bytes / 1024 / 1024;
    if (mb >= 1) return mb.toFixed(1) + ' MB';
    return (bytes / 1024).toFixed(0) + ' KB';
};
</script>

<template>
    <div class="max-w-4xl mx-auto px-4 py-10">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold">Download</h1>
            <p class="text-text-secondary mt-2">Unduh dokumen dan file sekolah</p>
        </div>

        <div v-if="!downloads?.length" class="text-center py-20 text-text-secondary">
            <i class="pi pi-download text-4xl mb-3"></i>
            <p>Belum ada file download.</p>
        </div>

        <div v-else class="space-y-8">
            <div v-for="(items, kategori) in grouped" :key="kategori">
                <h2 v-if="kategori" class="font-semibold text-lg mb-4">{{ kategori }}</h2>
                <div class="space-y-2">
                    <div v-for="item in items" :key="item.id"
                        class="bg-surface-card rounded-xl border border-border/50 p-4 flex items-center justify-between hover:shadow-sm transition-shadow">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center shrink-0">
                                <i class="pi pi-file text-primary"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="font-medium truncate">{{ item.judul }}</p>
                                <p class="text-xs text-text-secondary">
                                    {{ item.format?.toUpperCase() }} &middot; {{ formatUkuran(item.ukuran) }} &middot; {{ item.unduhan }} unduhan
                                </p>
                            </div>
                        </div>
                        <a :href="'/download-file/' + item.id"
                            class="shrink-0 bg-primary text-primary-contrast px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary/90 transition-colors">
                            <i class="pi pi-download mr-1"></i> Unduh
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
