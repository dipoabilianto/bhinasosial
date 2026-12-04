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
    teacher_subjects: Object,
});

const confirm = useConfirm();

const destroy = (id) => {
    confirm.require({
        message: 'Hapus pengampu mata pelajaran ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/academic/teacher-subjects/${id}`),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Pengampu Mata Pelajaran</h1>
            <Button label="Tambah" icon="pi pi-plus" @click="router.get('/academic/teacher-subjects/create')" />
        </div>

        <BaseTable :empty="!teacher_subjects?.data?.length">
            <DataTable :value="teacher_subjects?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (teacher_subjects?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="academic_year.nama" header="Tahun Akademik" />
                <Column field="teacher.nama_lengkap" header="Guru" />
                <Column field="subject.nama" header="Mata Pelajaran" />
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <div class="flex gap-1">
                            <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                                @click="router.get(`/academic/teacher-subjects/${data.id}/edit`)" />
                            <Button icon="pi pi-trash" severity="danger" outlined size="small"
                                @click="destroy(data.id)" />
                        </div>
                    </template>
                </Column>
            </DataTable>
        </BaseTable>

        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="teacher_subjects?.data?.length">
            <span v-if="teacher_subjects?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(teacher_subjects.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ teacher_subjects?.current_page ?? 1 }} / {{ teacher_subjects?.last_page ?? 1 }}</span>
            <span v-if="teacher_subjects?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(teacher_subjects.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
