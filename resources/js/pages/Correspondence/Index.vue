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
    letters: Object,
});

const confirm = useConfirm();
const search = ref('');

const onSearch = () => {
    router.get('/correspondence/letters', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus surat ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/correspondence/letters/${id}`),
    });
};

const send = (id) => {
    confirm.require({
        message: 'Kirim surat ini?',
        header: 'Konfirmasi Kirim',
        rejectLabel: 'Batal',
        acceptLabel: 'Kirim',
        accept: () => router.post(`/correspondence/letters/${id}/send`),
    });
};

const archive = (id) => {
    router.post(`/correspondence/letters/${id}/archive`);
};

const statusSeverity = (s) => {
    const map = { draft: 'warn', terkirim: 'success', arsip: 'info' };
    return map[s] || 'warn';
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Surat Menyurat</h1>
                <p class="text-sm text-text-secondary mt-1">Kelola surat keluar/masuk</p>
            </div>
            <div class="flex gap-2">
                <Button label="Template" icon="pi pi-file" severity="secondary" @click="router.get('/correspondence/templates')" />
                <Button label="Tulis Surat" icon="pi pi-plus" @click="router.get('/correspondence/letters/create')" />
            </div>
        </div>

        <BaseTable :empty="!letters?.data?.length" title="Daftar Surat">
            <template #search>
                <div class="flex items-center gap-2">
                    <i class="pi pi-search text-muted-color shrink-0"></i>
                    <InputText v-model="search" placeholder="Cari surat..." @keyup.enter="onSearch" class="flex-1" />
                    <Button severity="secondary" @click="onSearch">Cari</Button>
                </div>
            </template>
            <DataTable :value="letters?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (letters?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="nomor_surat" header="No. Surat" />
                <Column field="perihal" header="Perihal" />
                <Column field="tujuan" header="Tujuan" />
                <Column header="Status">
                    <template #body="{ data }">
                        <Tag :value="data.status" :severity="statusSeverity(data.status)" />
                    </template>
                </Column>
                <Column header="Aksi" style="width: 180px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/correspondence/letters/${data.id}/edit`)" />
                        <Button v-if="data.status === 'draft'" icon="pi pi-send" severity="success" outlined size="small" class="ml-1"
                            @click="send(data.id)" />
                        <Button v-if="data.status === 'terkirim'" icon="pi pi-archive" severity="info" outlined size="small" class="ml-1"
                            @click="archive(data.id)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>

        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="letters?.data?.length">
            <span v-if="letters?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(letters.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ letters?.current_page ?? 1 }} / {{ letters?.last_page ?? 1 }}</span>
            <span v-if="letters?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(letters.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
