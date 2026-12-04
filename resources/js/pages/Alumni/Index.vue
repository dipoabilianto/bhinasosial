<script setup>
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Tag from 'primevue/tag';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import BaseTable from '@/components/ui/BaseTable.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    alumni: Object,
    stats: Object,
});

const search = ref('');

const onSearch = () => {
    router.get('/alumni', { search: search.value }, { preserveState: true });
};

const sync = () => {
    router.post('/alumni/sync', {}, { preserveState: true });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Alumni</h1>
                <p class="text-sm text-text-secondary mt-1">Data alumni dan tracer study</p>
            </div>
            <div class="flex gap-2">
                <Button label="Sinkronisasi" icon="pi pi-refresh" severity="secondary" @click="sync" />
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-3 gap-4">
            <div class="bg-surface-card rounded-xl border border-border p-4">
                <p class="text-xs text-muted-color uppercase tracking-wider">Total Alumni</p>
                <p class="text-2xl font-bold">{{ stats?.total ?? 0 }}</p>
            </div>
            <div class="bg-surface-card rounded-xl border border-border p-4">
                <p class="text-xs text-muted-color uppercase tracking-wider">Tahun Aktif</p>
                <p class="text-2xl font-bold">{{ stats?.per_tahun?.length ?? 0 }}</p>
            </div>
            <div class="bg-surface-card rounded-xl border border-border p-4">
                <p class="text-xs text-muted-color uppercase tracking-wider">Tracer Terisi</p>
                <p class="text-2xl font-bold">{{ stats?.tersurvey ?? 0 }}</p>
            </div>
        </div>

        <!-- Distribution -->
        <div v-if="stats?.per_tahun?.length" class="bg-surface-card rounded-xl border border-border p-4">
            <p class="text-sm font-medium mb-2">Distribusi per Tahun</p>
            <div class="flex flex-wrap gap-2">
                <Tag v-for="t in stats.per_tahun" :key="t.tahun_lulus" severity="info">
                    {{ t.tahun_lulus }}: {{ t.total }} alumni
                </Tag>
            </div>
        </div>

        <BaseTable :empty="!alumni?.data?.length" title="Daftar Alumni">
            <template #search>
                <div class="flex items-center gap-2">
                    <i class="pi pi-search text-muted-color shrink-0"></i>
                    <InputText v-model="search" placeholder="Cari alumni..." @keyup.enter="onSearch" class="flex-1" />
                    <Button severity="secondary" @click="onSearch">Cari</Button>
                </div>
            </template>
            <DataTable :value="alumni?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (alumni?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="nama" header="Nama" />
                <Column field="tahun_lulus" header="Tahun Lulus" />
                <Column field="instansi" header="Instansi" />
                <Column field="posisi" header="Posisi" />
                <Column header="Tracer">
                    <template #body="{ data }">
                        <i v-if="data.tracer_at" class="pi pi-check-circle text-green-500" title="Terisi"></i>
                        <i v-else class="pi pi-times-circle text-muted-color" title="Belum"></i>
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="alumni?.data?.length">
            <span v-if="alumni?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(alumni.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ alumni?.current_page ?? 1 }} / {{ alumni?.last_page ?? 1 }}</span>
            <span v-if="alumni?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(alumni.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
