<script setup>
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import Tag from 'primevue/tag';
import InputText from 'primevue/inputtext';
import { useConfirm } from 'primevue/useconfirm';
import { ref } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    transcripts: Object,
});

const confirm = useConfirm();

const search = ref('');

const onSearch = () => {
    router.get('/academic/transcripts', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus transkrip ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/academic/transcripts/${id}`),
    });
};

const generatePdf = (id) => {
    router.post(`/academic/transcripts/${id}/generate-pdf`, {}, {
        preserveState: true,
        preserveScroll: true,
    });
};

const downloadPdf = (id) => {
    window.open(`/academic/transcripts/${id}/download`, '_blank');
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Transkrip</h1>
            <Button label="Tambah" icon="pi pi-plus" @click="router.get('/academic/transcripts/create')" />
        </div>

        <div class="flex items-center gap-2">
            <InputText v-model="search" placeholder="Cari..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!transcripts?.data?.length">
            <DataTable :value="transcripts?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (transcripts?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="student.nis" header="NIS" />
                <Column field="student.nama_lengkap" header="Siswa" />
                <Column field="nomor_transkrip" header="No. Transkrip" />
                <Column header="PDF" style="width: 100px">
                    <template #body="{ data }">
                        <Tag v-if="data.file_pdf" value="Tersedia" severity="success" />
                        <Tag v-else value="Belum" severity="warn" />
                    </template>
                </Column>
                <Column header="Aksi" style="width: 200px">
                    <template #body="{ data }">
                        <div class="flex gap-1">
                            <Button icon="pi pi-file-pdf" severity="info" outlined size="small"
                                :label="data.file_pdf ? 'Generate Ulang' : 'Generate PDF'"
                                @click="generatePdf(data.id)" />
                            <Button v-if="data.file_pdf" icon="pi pi-download" severity="success" outlined size="small"
                                label="Download" @click="downloadPdf(data.id)" />
                            <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                                @click="router.get(`/academic/transcripts/${data.id}/edit`)" />
                            <Button icon="pi pi-trash" severity="danger" outlined size="small"
                                @click="destroy(data.id)" />
                        </div>
                    </template>
                </Column>
            </DataTable>
        </BaseTable>

        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="transcripts?.data?.length">
            <span v-if="transcripts?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(transcripts.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ transcripts?.current_page ?? 1 }} / {{ transcripts?.last_page ?? 1 }}</span>
            <span v-if="transcripts?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(transcripts.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
