<script setup>
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Tag from 'primevue/tag';
import Image from 'primevue/image';
import { useConfirm } from 'primevue/useconfirm';
import { ref } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    galleries: Object,
});

const confirm = useConfirm();
const search = ref('');

const onSearch = () => {
    router.get('/website/galleries', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus galeri ini? Semua gambar di dalamnya akan ikut terhapus.',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/website/galleries/${id}`),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Galeri</h1>
                <p class="text-sm text-text-secondary mt-1">Kelola galeri foto</p>
            </div>
            <Button label="Tambah Galeri" icon="pi pi-plus" @click="router.get('/website/galleries/create')" />
        </div>

        <BaseTable :empty="!galleries?.data?.length" title="Daftar Galeri">
            <template #search>
                <div class="flex items-center gap-2">
                    <i class="pi pi-search text-muted-color shrink-0"></i>
                    <InputText v-model="search" placeholder="Cari galeri..." @keyup.enter="onSearch" class="flex-1" />
                    <Button severity="secondary" @click="onSearch">Cari</Button>
                </div>
            </template>
            <DataTable :value="galleries?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (galleries?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column header="Cover" style="width: 80px">
                    <template #body="{ data }">
                        <Image v-if="data.cover_img" :src="'/storage/' + data.cover_img" alt="cover" width="48" preview />
                        <div v-else class="w-12 h-12 rounded bg-surface-ground flex items-center justify-center">
                            <i class="pi pi-image text-muted-color"></i>
                        </div>
                    </template>
                </Column>
                <Column field="judul" header="Judul" />
                <Column header="Status">
                    <template #body="{ data }">
                        <Tag :value="data.status" :severity="data.status === 'published' ? 'success' : 'warn'" />
                    </template>
                </Column>
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/website/galleries/${data.id}/edit`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="galleries?.data?.length">
            <span v-if="galleries?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(galleries.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ galleries?.current_page ?? 1 }} / {{ galleries?.last_page ?? 1 }}</span>
            <span v-if="galleries?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(galleries.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
