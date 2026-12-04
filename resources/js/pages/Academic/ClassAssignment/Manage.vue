<script setup>
import { router } from '@inertiajs/vue3';
import { ref, computed, reactive } from 'vue';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Select from 'primevue/select';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import { useToast } from '@/composables/useToast';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    study_groups: Array,
    students: Array,
    grade_levels: Array,
    departments: Array,
    academic_years: Array,
    filters: Object,
});

const { showSuccess, showError } = useToast();

const selectedAcademicYear = ref(props.filters?.academic_year_id ?? props.academic_years?.[0]?.id ?? null);
const selectedGradeLevel = ref(props.filters?.grade_level_id ?? null);
const selectedDepartment = ref(props.filters?.department_id ?? null);
const tanggalMasuk = ref('');
const saving = ref(false);

const assignments = reactive({});

props.students.forEach(s => {
    assignments[s.id] = null;
});

const studyGroupOptions = computed(() => {
    return (props.study_groups || []).map(sg => ({
        id: sg.id,
        label: `${sg.nama} (${sg.class_assignments_count}/${sg.kapasitas ?? '-'})`,
    }));
});

const tableData = computed(() => {
    return (props.students || []).map(s => ({
        ...s,
        selected_group_id: assignments[s.id] ?? null,
    }));
});

const assignedCount = computed(() => Object.values(assignments).filter(Boolean).length);

const applyFilters = () => {
    router.get('/class-assignments/manage', {
        academic_year_id: selectedAcademicYear.value,
        grade_level_id: selectedGradeLevel.value,
        department_id: selectedDepartment.value,
    }, { preserveState: false });
};

const setAssignment = (studentId) => {
};

const fillAbjad = () => {
    const groups = props.study_groups;
    if (!groups?.length) return;
    const sorted = [...props.students].sort((a, b) => a.nama_lengkap.localeCompare(b.nama_lengkap));
    sorted.forEach((s, i) => {
        assignments[s.id] = groups[i % groups.length].id;
    });
};

const fillAcak = () => {
    const groups = props.study_groups;
    if (!groups?.length) return;
    const shuffled = [...props.students].sort(() => Math.random() - 0.5);
    shuffled.forEach((s, i) => {
        assignments[s.id] = groups[i % groups.length].id;
    });
};

const fillSnake = () => {
    const groups = props.study_groups;
    if (!groups?.length) return;
    let forward = true;
    let idx = 0;
    const sorted = [...props.students].sort((a, b) => a.nama_lengkap.localeCompare(b.nama_lengkap));
    sorted.forEach((s) => {
        assignments[s.id] = groups[idx].id;
        if (forward) {
            idx++;
            if (idx >= groups.length) { idx = groups.length - 1; forward = false; }
        } else {
            idx--;
            if (idx < 0) { idx = 0; forward = true; }
        }
    });
};

const resetAssignments = () => {
    props.students.forEach(s => {
        assignments[s.id] = null;
    });
};

const saveAll = () => {
    const data = Object.entries(assignments)
        .filter(([, groupId]) => groupId != null)
        .map(([studentId, groupId]) => ({
            student_id: Number(studentId),
            study_group_id: groupId,
        }));

    if (!data.length) {
        showError('Tidak ada penempatan untuk disimpan.');
        return;
    }

    saving.value = true;
    router.post('/class-assignments/manage', {
        assignments: data,
        tanggal_masuk: tanggalMasuk.value,
    }, {
        preserveState: false,
        onSuccess: () => {
            showSuccess('Penempatan siswa berhasil disimpan.');
        },
        onError: (errors) => {
            const first = Object.values(errors).find(Boolean);
            if (first) showError(first);
        },
        onFinish: () => {
            saving.value = false;
        },
    });
};

const formatGroupLabel = (sg) => {
    return `${sg.nama} (${sg.class_assignments_count}/${sg.kapasitas ?? '-'})`;
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Atur Rombel</h1>
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/class-assignments')" />
        </div>

        <div class="bg-surface-card rounded-xl border border-border p-4 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                <div>
                    <label class="block text-sm font-medium mb-1">Tahun Ajaran</label>
                    <Select v-model="selectedAcademicYear" :options="academic_years" option-label="nama" option-value="id"
                        class="w-full" placeholder="Pilih TA" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tingkat</label>
                    <Select v-model="selectedGradeLevel" :options="grade_levels" option-label="tingkat" option-value="id"
                        class="w-full" placeholder="Semua Tingkat" :showClear="true" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jurusan</label>
                    <Select v-model="selectedDepartment" :options="departments" option-label="nama" option-value="id"
                        class="w-full" placeholder="Semua Jurusan" :showClear="true" />
                </div>
                <Button label="Terapkan Filter" icon="pi pi-filter" @click="applyFilters" />
            </div>
        </div>

        <template v-if="students?.length">
            <div class="bg-surface-card rounded-xl border border-border p-4">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <div>
                        <span class="font-medium">{{ students.length }}</span> siswa belum memiliki rombel
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <Button label="Abjad" icon="pi pi-sort-alpha-down" severity="info" outlined size="small"
                            @click="fillAbjad" :disabled="!study_groups?.length" />
                        <Button label="Acak" icon="pi pi-shuffle" severity="warning" outlined size="small"
                            @click="fillAcak" :disabled="!study_groups?.length" />
                        <Button label="Snake" icon="pi pi-bolt" severity="help" outlined size="small"
                            @click="fillSnake" :disabled="!study_groups?.length" />
                        <Button label="Reset" icon="pi pi-undo" severity="danger" outlined size="small"
                            @click="resetAssignments" />
                    </div>
                </div>

                <DataTable :value="tableData" striped-rows scrollable scroll-height="600px">
                    <Column header="#" style="width: 50px">
                        <template #body="{ index }">{{ index + 1 }}</template>
                    </Column>
                    <Column field="nis" header="NIS" style="width: 100px" />
                    <Column field="nama_lengkap" header="Nama" />
                    <Column header="Rombel" style="min-width: 220px">
                        <template #body="{ data }">
                            <Select v-model="assignments[data.id]" :options="study_groups" option-label="nama"
                                option-value="id" class="w-full" placeholder="-- Pilih Rombel --" filter
                                @update:modelValue="setAssignment(data.id)">
                                <template #option="slotProps">
                                    {{ formatGroupLabel(slotProps.option) }}
                                </template>
                                <template #value="slotProps">
                                    {{ slotProps.value ? formatGroupLabel(study_groups.find(sg => sg.id === slotProps.value)) : '-- Pilih Rombel --' }}
                                </template>
                            </Select>
                        </template>
                    </Column>
                </DataTable>
            </div>

            <div class="bg-surface-card rounded-xl border border-border p-4">
                <div class="flex flex-wrap items-end gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Tanggal Masuk (semua)</label>
                        <InputText v-model="tanggalMasuk" type="date" class="w-full" />
                    </div>
                    <Button label="Simpan Semua" icon="pi pi-check" @click="saveAll" :loading="saving"
                        :disabled="!assignedCount" />
                    <span v-if="assignedCount" class="text-sm text-muted-color self-center">
                        {{ assignedCount }} siswa akan ditempatkan
                    </span>
                </div>
            </div>
        </template>

        <div v-else class="bg-surface-card rounded-xl border border-border p-8 text-center text-muted-color">
            Tidak ada siswa yang perlu ditempatkan. Semua siswa sudah memiliki rombel
            <template v-if="selectedGradeLevel || selectedDepartment">untuk filter yang dipilih</template>.
        </div>
    </div>
</template>
