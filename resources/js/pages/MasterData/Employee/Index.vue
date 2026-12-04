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
    employees: Object,
});

const confirm = useConfirm();



const search = ref('');

const onSearch = () => {
    router.get('/employees', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus karyawan ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/employees/${id}`),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Karyawan</h1>
            <Button label="Tambah" icon="pi pi-plus" @click="router.get('/employees/create')" />
        </div>

        <div class="flex items-center gap-2">
            <InputText v-model="search" placeholder="Cari..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!employees?.data?.length">
            <DataTable :value="employees?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (employees?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="nik" header="NIK" />
                <Column field="nama_lengkap" header="Nama Lengkap" />
                <Column field="jabatan" header="Jabatan" />
                <Column field="jenis_kelamin" header="JK">
                    <template #body="{ data }">
                        {{ data.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </template>
                </Column>
                <Column field="status" header="Status">
                    <template #body="{ data }">
                        <Tag :value="data.status ? 'Aktif' : 'Nonaktif'" :severity="data.status ? 'success' : 'danger'" />
                    </template>
                </Column>
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <div class="flex gap-1">
                            <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                                @click="router.get(`/employees/${data.id}/edit`)" />
                            <Button icon="pi pi-trash" severity="danger" outlined size="small"
                                @click="destroy(data.id)" />
                        </div>
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="employees?.data?.length">
            <span v-if="employees?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(employees.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ employees?.current_page ?? 1 }} / {{ employees?.last_page ?? 1 }}</span>
            <span v-if="employees?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(employees.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
