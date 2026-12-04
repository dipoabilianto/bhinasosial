<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import InputNumber from 'primevue/inputnumber';
import Button from 'primevue/button';
import Select from 'primevue/select';
import { computed, watch } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    study_group_id: Number,
    subject_id: Number,
    students: Array,
    study_groups: Array,
    subjects: Array,
});

const jenisOptions = [
    { label: 'Tugas', value: 'tugas' },
    { label: 'UTS', value: 'uts' },
    { label: 'UAS', value: 'uas' },
];

const form = useForm({
    study_group_id: props.study_group_id,
    subject_id: props.subject_id,
    jenis: null,
    scores: {},
});

const initScores = () => {
    if (props.students) {
        props.students.forEach((s) => {
            form.scores[s.id] = null;
        });
    }
};

initScores();

const submit = () => {
    form.post('/academic/scores/bulk');
};

const loadStudents = () => {
    if (form.study_group_id) {
        router.get(`/academic/scores/input/${form.study_group_id}`, {
            subject_id: form.subject_id,
        }, { preserveState: true });
    }
};

const exportExcel = () => {
    if (!form.study_group_id) return;
    window.open(`/academic/scores/export?study_group_id=${form.study_group_id}&semester_id=`, '_blank');
};
</script>

<template>
    <div class="space-y-4">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text @click="router.get('/academic/scores')" />
            <h1 class="text-2xl font-bold mt-2">Input Nilai</h1>
        </div>

        <div class="bg-surface-card rounded-xl border border-border p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium mb-1">Rombel *</label>
                    <Select v-model="form.study_group_id" :options="study_groups" option-value="id" option-label="nama"
                        class="w-full" placeholder="Pilih rombel" @change="loadStudents" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Mata Pelajaran</label>
                    <Select v-model="form.subject_id" :options="subjects" option-value="id" option-label="nama"
                        class="w-full" placeholder="Pilih mapel" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jenis Nilai *</label>
                    <Select v-model="form.jenis" :options="jenisOptions" option-label="label" option-value="value"
                        class="w-full" placeholder="Pilih jenis" />
                    <small v-if="form.errors.jenis" class="text-red-500">{{ form.errors.jenis }}</small>
                </div>
            </div>

            <DataTable :value="students || []" striped-rows>
                <Column field="nis" header="NIS" />
                <Column field="nama_lengkap" header="Nama Siswa" />
                <Column header="Nilai">
                    <template #body="{ data }">
                        <InputNumber v-model="form.scores[data.id]" :min="0" :max="100" class="w-32" />
                    </template>
                </Column>
            </DataTable>

            <div class="mt-6 flex items-center gap-3" v-if="students?.length">
                <Button label="Simpan Semua" icon="pi pi-check" :loading="form.processing" @click="submit" />
                <Button label="Export Excel" icon="pi pi-file-export" severity="secondary" outlined @click="exportExcel" />
            </div>
        </div>
    </div>
</template>
