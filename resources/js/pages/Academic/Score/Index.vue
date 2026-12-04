<script setup>
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import Select from 'primevue/select';
import InputText from 'primevue/inputtext';
import { useConfirm } from 'primevue/useconfirm';
import { ref } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    scores: Object,
    study_groups: Array,
    subjects: Array,
    semesters: Array,
});

const confirm = useConfirm();

const search = ref('');
const studyGroup = ref(null);
const subject = ref(null);
const semester = ref(null);

const applyFilters = () => {
    router.get('/academic/scores', {
        search: search.value || undefined,
        study_group_id: studyGroup.value || undefined,
        subject_id: subject.value || undefined,
        semester_id: semester.value || undefined,
    }, { preserveState: true });
};

const clearFilters = () => {
    search.value = '';
    studyGroup.value = null;
    subject.value = null;
    semester.value = null;
    router.get('/academic/scores', {}, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus nilai ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/academic/scores/${id}`),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Nilai</h1>
            <Button label="Input Nilai" icon="pi pi-plus" @click="router.get('/academic/scores/input')" />
        </div>

        <div class="flex flex-wrap items-center gap-2 bg-surface-card rounded-xl border border-border p-4">
            <InputText v-model="search" placeholder="Cari..." class="w-48" @keyup.enter="applyFilters" />
            <Select v-model="studyGroup" :options="study_groups" optionLabel="nama" optionValue="id"
                placeholder="Filter kelas" class="w-44" @change="applyFilters" showClear />
            <Select v-model="subject" :options="subjects" optionLabel="nama" optionValue="id"
                placeholder="Filter mapel" class="w-48" @change="applyFilters" showClear />
            <Select v-model="semester" :options="semesters" optionLabel="label" optionValue="id"
                placeholder="Filter semester" class="w-52" @change="applyFilters" showClear />
            <Button icon="pi pi-search" severity="secondary" @click="applyFilters" />
            <Button icon="pi pi-filter-slash" severity="secondary" text @click="clearFilters" v-tooltip.top="'Reset filter'" />
        </div>

        <BaseTable :empty="!scores?.data?.length">
            <DataTable :value="scores?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (scores?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="student.nama_lengkap" header="Siswa" />
                <Column field="subject.nama" header="Mapel" />
                <Column field="study_group.nama" header="Kelas" />
                <Column header="Semester">
                    <template #body="{ data }">
                        {{ data.semester?.academic_year?.nama ? data.semester.academic_year.nama + ' ' + data.semester.nama : '-' }}
                    </template>
                </Column>
                <Column field="tipe" header="Jenis" />
                <Column field="nilai" header="Nilai" />
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/academic/scores/${data.id}/edit`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="scores?.data?.length">
            <span v-if="scores?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(scores.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ scores?.current_page ?? 1 }} / {{ scores?.last_page ?? 1 }}</span>
            <span v-if="scores?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(scores.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
