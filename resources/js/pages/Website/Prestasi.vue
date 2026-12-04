<script setup>
import WebsiteLayout from '@/layouts/WebsiteLayout.vue';

defineOptions({ layout: WebsiteLayout });

defineProps({
    achievements: Object,
});

const tingkatBadge = (t) => {
    const colors = {
        sekolah: 'bg-blue-100 text-blue-700',
        kecamatan: 'bg-green-100 text-green-700',
        kabupaten: 'bg-yellow-100 text-yellow-700',
        provinsi: 'bg-orange-100 text-orange-700',
        nasional: 'bg-red-100 text-red-700',
        internasional: 'bg-purple-100 text-purple-700',
    };
    return colors[t] || 'bg-gray-100 text-gray-700';
};
</script>

<template>
    <div class="max-w-7xl mx-auto px-4 py-10">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold">Prestasi</h1>
            <p class="text-text-secondary mt-2">Pencapaian siswa dan sekolah</p>
        </div>

        <div v-if="!achievements?.data?.length" class="text-center py-20 text-text-secondary">
            <i class="pi pi-trophy text-4xl mb-3"></i>
            <p>Belum ada prestasi.</p>
        </div>

        <div v-else class="grid md:grid-cols-3 gap-6">
            <div v-for="item in achievements.data" :key="item.id"
                class="bg-surface-card rounded-xl border border-border/50 p-5 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center shrink-0">
                        <i class="pi pi-star text-amber-600"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold line-clamp-2">{{ item.judul }}</h3>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 mb-2">
                    <span v-if="item.jenis" class="text-xs bg-primary/10 text-primary px-2 py-0.5 rounded-full">{{ item.jenis }}</span>
                    <span v-if="item.tingkat" class="text-xs px-2 py-0.5 rounded-full" :class="tingkatBadge(item.tingkat)">{{ item.tingkat }}</span>
                    <span v-if="item.tahun" class="text-xs text-text-secondary">{{ item.tahun }}</span>
                </div>
                <p v-if="item.deskripsi" class="text-sm text-text-secondary line-clamp-3">{{ item.deskripsi }}</p>
            </div>
        </div>
    </div>
</template>
