<script setup>
import WebsiteLayout from '@/layouts/WebsiteLayout.vue';

defineOptions({ layout: WebsiteLayout });

defineProps({
    agendas: Object,
});
</script>

<template>
    <div class="max-w-7xl mx-auto px-4 py-10">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold">Agenda</h1>
            <p class="text-text-secondary mt-2">Kegiatan dan acara sekolah</p>
        </div>

        <div v-if="!agendas?.data?.length" class="text-center py-20 text-text-secondary">
            <i class="pi pi-calendar text-4xl mb-3"></i>
            <p>Belum ada agenda.</p>
        </div>

        <div v-else class="grid md:grid-cols-2 gap-4">
            <div v-for="agenda in agendas.data" :key="agenda.id"
                class="flex items-start gap-4 bg-surface-card rounded-xl border border-border/50 p-5 hover:shadow-md transition-shadow">
                <div class="flex flex-col items-center justify-center w-14 h-14 rounded-xl bg-primary/10 text-primary shrink-0">
                    <span class="text-lg font-bold">{{ new Date(agenda.tanggal_mulai).getDate() }}</span>
                    <span class="text-xs font-medium -mt-1">{{ new Date(agenda.tanggal_mulai).toLocaleDateString('id-ID', { month: 'short' }) }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold">{{ agenda.judul }}</h3>
                    <div class="flex flex-wrap gap-3 mt-1 text-xs text-text-secondary">
                        <span v-if="agenda.jam" class="flex items-center gap-1">
                            <i class="pi pi-clock"></i> {{ agenda.jam }}
                        </span>
                        <span v-if="agenda.lokasi" class="flex items-center gap-1">
                            <i class="pi pi-map-marker"></i> {{ agenda.lokasi }}
                        </span>
                        <span v-if="agenda.tanggal_selesai && agenda.tanggal_selesai !== agenda.tanggal_mulai" class="flex items-center gap-1">
                            <i class="pi pi-calendar"></i> s/d {{ new Date(agenda.tanggal_selesai).toLocaleDateString('id-ID') }}
                        </span>
                    </div>
                    <p v-if="agenda.deskripsi" class="text-sm text-text-secondary mt-2 line-clamp-2">{{ agenda.deskripsi }}</p>
                </div>
            </div>
        </div>
    </div>
</template>
