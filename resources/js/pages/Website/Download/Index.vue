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
    downloads: Object,
});

const confirm = useConfirm();
const search = ref('');

const onSearch = () => {
    router.get('/website/downloads', { search: search.value }, { preserveState: true });
};

const formatUkuran = (bytes) => {
    if (!bytes) return '-';
    const mb = bytes / 1024 / 1024;
    if (mb >= 1) return mb.toFixed(1) + ' MB';
    return (bytes / 1024).toFixed(1) + ' KB';
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus file download ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/website/downloads/${id}`),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Download</h1>
                <p class="text-sm text-text-secondary mt-1">Kelola file yang dapat diunduh publik</p>
            </div>
            <Button label="Tambah File" icon="pi pi-plus" @click="router.get('/website/downloads/create')" />
        </div>

        <BaseTable :empty="!downloads?.data?.length" title="Daftar Download">
            <template #search>
                <div class="flex items-center gap-2">
                    <i class="pi pi-search text-muted-color shrink-0"></i>
                    <InputText v-model="search" placeholder="Cari file..." @keyup.enter="onSearch" class="flex-1" />
                    <Button severity="secondary" @click="onSearch">Cari</Button>
                </div>
            </template>
            <DataTable :value="downloads?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (downloads?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="judul" header="Judul" />
                <Column field="kategori" header="Kategori" />
                <Column field="format" header="Format" style="width: 80px">
                    <template #body="{ data }">
                        <Tag :value="data.format?.toUpperCase()" severity="info" />
                    </template>
                </Column>
                <Column header="Ukuran" style="width: 100px">
                    <template #body="{ data }">
                        {{ formatUkuran(data.ukuran) }}
                    </template>
                </Column>
                <Column field="unduhan" header="Diunduh" style="width: 80px" />
                <Column header="Status">
                    <template #body="{ data }">
                        <Tag :value="data.status" :severity="data.status === 'published' ? 'success' : 'warn'" />
                    </template>
                </Column>
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/website/downloads/${data.id}/edit`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>

        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="downloads?.data?.length">
            <span v-if="downloads?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(downloads.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ downloads?.current_page ?? 1 }} / {{ downloads?.last_page ?? 1 }}</span>
            <span v-if="downloads?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(downloads.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
