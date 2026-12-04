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
    rooms: Object,
});

const confirm = useConfirm();



const search = ref('');

const onSearch = () => {
    router.get('/rooms', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus ruangan ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/rooms/${id}`),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Ruangan</h1>
            <Button label="Tambah" icon="pi pi-plus" @click="router.get('/rooms/create')" />
        </div>

        <div class="flex items-center gap-2">
            <InputText v-model="search" placeholder="Cari..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!rooms?.data?.length">
            <DataTable :value="rooms?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (rooms?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="kode" header="Kode" />
                <Column field="nama" header="Nama" />
                <Column field="tipe" header="Tipe">
                    <template #body="{ data }">
                        <Tag :value="data.tipe" severity="info" />
                    </template>
                </Column>
                <Column field="kapasitas" header="Kapasitas" />
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <div class="flex gap-1">
                            <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                                @click="router.get(`/rooms/${data.id}/edit`)" />
                            <Button icon="pi pi-trash" severity="danger" outlined size="small"
                                @click="destroy(data.id)" />
                        </div>
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="rooms?.data?.length">
            <span v-if="rooms?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(rooms.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ rooms?.current_page ?? 1 }} / {{ rooms?.last_page ?? 1 }}</span>
            <span v-if="rooms?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(rooms.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
