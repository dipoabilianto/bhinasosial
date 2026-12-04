<script setup>
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import Tag from 'primevue/tag';
import { useConfirm } from 'primevue/useconfirm';
import { ref } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    registrations: Object,
});

const confirm = useConfirm();
const search = ref('');
const statusFilter = ref(null);

const statusOptions = [
    { label: 'Semua Status', value: null },
    { label: 'Pending', value: 'pending' },
    { label: 'Lulus Admin', value: 'lulus_administrasi' },
    { label: 'Tidak Lulus Admin', value: 'tidak_lulus_administrasi' },
    { label: 'Lulus Seleksi', value: 'lulus_seleksi' },
    { label: 'Tidak Lulus Seleksi', value: 'tidak_lulus_seleksi' },
    { label: 'Diterima', value: 'diterima' },
    { label: 'Ditolak', value: 'ditolak' },
    { label: 'Daftar Ulang', value: 'daftar_ulang' },
];

const statusSeverity = (s) => {
    const map = {
        pending: 'warn',
        lulus_administrasi: 'info',
        tidak_lulus_administrasi: 'danger',
        lulus_seleksi: 'info',
        tidak_lulus_seleksi: 'danger',
        diterima: 'success',
        ditolak: 'danger',
        daftar_ulang: 'success',
    };
    return map[s] || 'warn';
};

const onSearch = () => {
    router.get('/ppdb/registrations', { search: search.value, status: statusFilter.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus pendaftaran ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/ppdb/registrations/${id}`),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">PPDB</h1>
                <p class="text-sm text-text-secondary mt-1">Kelola pendaftaran peserta didik baru</p>
            </div>
        </div>

        <BaseTable :empty="!registrations?.data?.length" title="Daftar Pendaftaran">
            <template #search>
                <div class="flex items-center gap-2">
                    <i class="pi pi-search text-muted-color shrink-0"></i>
                    <InputText v-model="search" placeholder="Cari nama/no. pendaftaran..." @keyup.enter="onSearch" class="flex-1" />
                    <Select v-model="statusFilter" :options="statusOptions" option-value="value" option-label="label" class="w-48" @change="onSearch" />
                    <Button severity="secondary" @click="onSearch">Cari</Button>
                </div>
            </template>
            <DataTable :value="registrations?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (registrations?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="nomor_pendaftaran" header="No. Daftar" />
                <Column field="nama_lengkap" header="Nama" />
                <Column field="jalur_pendaftaran" header="Jalur" />
                <Column field="asal_sekolah" header="Asal Sekolah" />
                <Column header="Status">
                    <template #body="{ data }">
                        <Tag :value="data.status" :severity="statusSeverity(data.status)" />
                    </template>
                </Column>
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-eye" severity="secondary" outlined size="small"
                            @click="router.get(`/ppdb/registrations/${data.id}`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>

        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="registrations?.data?.length">
            <span v-if="registrations?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(registrations.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ registrations?.current_page ?? 1 }} / {{ registrations?.last_page ?? 1 }}</span>
            <span v-if="registrations?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(registrations.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
