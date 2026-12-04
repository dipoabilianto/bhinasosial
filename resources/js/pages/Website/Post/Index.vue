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
    posts: Object,
});

const confirm = useConfirm();
const search = ref('');

const onSearch = () => {
    router.get('/website/posts', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus berita ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/website/posts/${id}`),
    });
};

const statusSeverity = (status) => {
    return status === 'published' ? 'success' : 'warn';
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Berita</h1>
                <p class="text-sm text-text-secondary mt-1">Kelola berita dan artikel website</p>
            </div>
            <Button label="Tambah Berita" icon="pi pi-plus" @click="router.get('/website/posts/create')" />
        </div>

        <BaseTable :empty="!posts?.data?.length" title="Daftar Berita">
            <template #search>
                <div class="flex items-center gap-2">
                    <i class="pi pi-search text-muted-color shrink-0"></i>
                    <InputText v-model="search" placeholder="Cari berita..." @keyup.enter="onSearch" class="flex-1" />
                    <Button severity="secondary" @click="onSearch">Cari</Button>
                </div>
            </template>
            <DataTable :value="posts?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (posts?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="judul" header="Judul" />
                <Column field="kategori" header="Kategori" />
                <Column header="Status">
                    <template #body="{ data }">
                        <Tag :value="data.status" :severity="statusSeverity(data.status)" />
                    </template>
                </Column>
                <Column field="publish_at" header="Tgl Terbit">
                    <template #body="{ data }">
                        {{ data.publish_at ? new Date(data.publish_at).toLocaleDateString('id-ID') : '-' }}
                    </template>
                </Column>
                <Column field="author.name" header="Penulis" />
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/website/posts/${data.id}/edit`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="posts?.data?.length">
            <span v-if="posts?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(posts.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ posts?.current_page ?? 1 }} / {{ posts?.last_page ?? 1 }}</span>
            <span v-if="posts?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(posts.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
