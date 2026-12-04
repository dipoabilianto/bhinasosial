<script setup>
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import { useConfirm } from 'primevue/useconfirm';


defineOptions({ layout: DashboardLayout });

const props = defineProps({
    kkms: Object,
});

const confirm = useConfirm();

const destroy = (id) => {
    confirm.require({
        message: 'Hapus KKM ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/academic/kkms/${id}`),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">KKM</h1>
            <Button label="Tambah" icon="pi pi-plus" @click="router.get('/academic/kkms/create')" />
        </div>

        <BaseTable :empty="!kkms?.data?.length">
            <DataTable :value="kkms?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (kkms?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="subject.nama" header="Mata Pelajaran" />
                <Column field="grade_level.nama" header="Tingkat" />
                <Column field="nilai" header="Nilai KKM" />
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <div class="flex gap-1">
                            <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                                @click="router.get(`/academic/kkms/${data.id}/edit`)" />
                            <Button icon="pi pi-trash" severity="danger" outlined size="small"
                                @click="destroy(data.id)" />
                        </div>
                    </template>
                </Column>
            </DataTable>
        </BaseTable>

        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="kkms?.data?.length">
            <span v-if="kkms?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(kkms.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ kkms?.current_page ?? 1 }} / {{ kkms?.last_page ?? 1 }}</span>
            <span v-if="kkms?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(kkms.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
