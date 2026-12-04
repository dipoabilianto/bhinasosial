<script setup>
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Tag from 'primevue/tag';
import { useConfirm } from 'primevue/useconfirm';
import { ref } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    agendas: Object,
});

const confirm = useConfirm();
const search = ref('');

const onSearch = () => {
    router.get('/website/agendas', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus agenda ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/website/agendas/${id}`),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Agenda</h1>
                <p class="text-sm text-text-secondary mt-1">Kelola agenda dan kegiatan sekolah</p>
            </div>
            <Button label="Tambah Agenda" icon="pi pi-plus" @click="router.get('/website/agendas/create')" />
        </div>

        <BaseTable :empty="!agendas?.data?.length" title="Daftar Agenda">
            <template #search>
                <div class="flex items-center gap-2">
                    <i class="pi pi-search text-muted-color shrink-0"></i>
                    <InputText v-model="search" placeholder="Cari agenda..." @keyup.enter="onSearch" class="flex-1" />
                    <Button severity="secondary" @click="onSearch">Cari</Button>
                </div>
            </template>
            <DataTable :value="agendas?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (agendas?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="judul" header="Judul" />
                <Column field="tanggal_mulai" header="Tanggal">
                    <template #body="{ data }">
                        {{ new Date(data.tanggal_mulai).toLocaleDateString('id-ID') }}
                        <template v-if="data.tanggal_selesai && data.tanggal_selesai !== data.tanggal_mulai">
                            - {{ new Date(data.tanggal_selesai).toLocaleDateString('id-ID') }}
                        </template>
                    </template>
                </Column>
                <Column field="jam" header="Jam">
                    <template #body="{ data }">{{ data.jam || '-' }}</template>
                </Column>
                <Column field="lokasi" header="Lokasi" />
                <Column header="Status">
                    <template #body="{ data }">
                        <Tag :value="data.status" :severity="data.status === 'published' ? 'success' : 'warn'" />
                    </template>
                </Column>
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/website/agendas/${data.id}/edit`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="agendas?.data?.length">
            <span v-if="agendas?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(agendas.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ agendas?.current_page ?? 1 }} / {{ agendas?.last_page ?? 1 }}</span>
            <span v-if="agendas?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(agendas.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
