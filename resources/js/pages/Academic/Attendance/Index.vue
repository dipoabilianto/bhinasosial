<script setup>
import { router, usePage } from '@inertiajs/vue3';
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
    attendances: Object,
});

const confirm = useConfirm();

const search = ref('');

const onSearch = () => {
    router.get('/academic/attendances', { search: search.value }, { preserveState: true });
};

const statusSeverity = {
    hadir: 'success',
    izin: 'warn',
    sakit: 'info',
    alpha: 'danger',
};

const statusLabel = {
    hadir: 'Hadir',
    izin: 'Izin',
    sakit: 'Sakit',
    alpha: 'Alpha',
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus absensi ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
            accept: () => router.delete(`/academic/attendances/${id}`),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Absensi</h1>
            <Button label="Ambil Absensi" icon="pi pi-check-circle" severity="info" outlined
                @click="router.get('/academic/attendances/take')" />
            <Button label="Tambah" icon="pi pi-plus" @click="router.get('/academic/attendances/create')" />
        </div>

        <div class="flex items-center gap-2">
            <InputText v-model="search" placeholder="Cari..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!attendances?.data?.length">
            <DataTable :value="attendances?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (attendances?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="tanggal" header="Tanggal" />
                <Column field="schedule.study_group.nama" header="Jadwal" />
                <Column field="student.nama_lengkap" header="Siswa" />
                <Column header="Status">
                    <template #body="{ data }">
                        <Tag :value="statusLabel[data.status] || data.status" :severity="statusSeverity[data.status] || 'secondary'" />
                    </template>
                </Column>
                <Column field="keterangan" header="Keterangan" />
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/academic/attendances/${data.id}/edit`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>

        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="attendances?.data?.length">
            <span v-if="attendances?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(attendances.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ attendances?.current_page ?? 1 }} / {{ attendances?.last_page ?? 1 }}</span>
            <span v-if="attendances?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(attendances.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
