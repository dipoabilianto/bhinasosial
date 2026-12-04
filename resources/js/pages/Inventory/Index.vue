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
    items: Object,
});

const confirm = useConfirm();
const search = ref('');

const onSearch = () => {
    router.get('/inventory/items', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus barang ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/inventory/items/${id}`),
    });
};

const kondisiSeverity = (k) => {
    const map = { baik: 'success', rusak_ringan: 'warn', rusak_berat: 'danger' };
    return map[k] || 'info';
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Inventaris</h1>
                <p class="text-sm text-text-secondary mt-1">Kelola barang inventaris sekolah</p>
            </div>
            <Button label="Tambah Barang" icon="pi pi-plus" @click="router.get('/inventory/items/create')" />
        </div>

        <BaseTable :empty="!items?.data?.length" title="Daftar Barang">
            <template #search>
                <div class="flex items-center gap-2">
                    <i class="pi pi-search text-muted-color shrink-0"></i>
                    <InputText v-model="search" placeholder="Cari barang..." @keyup.enter="onSearch" class="flex-1" />
                    <Button severity="secondary" @click="onSearch">Cari</Button>
                </div>
            </template>
            <DataTable :value="items?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (items?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="nama" header="Nama" />
                <Column field="kategori" header="Kategori" />
                <Column field="ruang" header="Ruang" />
                <Column header="Kondisi">
                    <template #body="{ data }">
                        <Tag :value="data.kondisi" :severity="kondisiSeverity(data.kondisi)" />
                    </template>
                </Column>
                <Column field="jumlah" header="Jumlah" style="width: 80px" />
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/inventory/items/${data.id}/edit`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="items?.data?.length">
            <span v-if="items?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(items.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ items?.current_page ?? 1 }} / {{ items?.last_page ?? 1 }}</span>
            <span v-if="items?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(items.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
