<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import { useConfirm } from 'primevue/useconfirm';
import { ref, computed, watch, reactive } from 'vue';
import { useToast } from '@/composables/useToast';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    school_classes: Object,
    grade_levels: Array,
    departments: Array,
    competency_skills: Array,
    class_counts: Object,
});

const confirm = useConfirm();


const search = ref('');

const gradeLevel = computed(() =>
    props.grade_levels?.find(g => g.id === form.grade_level_id)
);

const selectedDepartment = computed(() =>
    props.departments?.find(d => d.id === form.department_id)
);

const filteredCompetencySkills = computed(() =>
    props.competency_skills?.filter(c => c.department_id === form.department_id) || []
);

const generatedNama = computed(() => {
    if (!form.grade_level_id) return '';
    const tingkat = gradeLevel.value?.nama || '';
    const kode = selectedDepartment.value?.kode || '';
    const key = `${form.grade_level_id}_${form.department_id || 0}`;
    const existing = props.class_counts?.[key] || 0;
    const seq = existing + 1;
    return trim(`${tingkat} ${kode} ${seq}`);
});

const { showError } = useToast();

const form = useForm({
    grade_level_id: null,
    department_id: null,
    competency_skill_id: null,
});

const shake = reactive({});

watch(() => form.errors, (errors) => {
    const values = Object.values(errors).filter(Boolean);
    if (values.length) showError(values[0]);
    for (const key of Object.keys(errors)) {
        if (errors[key]) shake[key] = true;
    }
}, { deep: true });

const onAnimEnd = (field) => { shake[field] = false; };

function trim(str) {
    return str.replace(/\s+/g, ' ').trim();
}

const onSearch = () => {
    router.get('/school-classes', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus kelas ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/school-classes/${id}`),
    });
};

const submit = () => {
    form.post('/school-classes', {
        preserveState: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <div class="space-y-4">
        <h1 class="text-2xl font-bold">Kelas</h1>

        <form @submit.prevent="submit" class="bg-surface-card rounded-xl border border-border p-4">
            <div class="flex items-end gap-4 flex-wrap">
                <div class="min-w-36">
                    <label class="block text-sm font-medium mb-1">Tingkat *</label>
                    <Select v-model="form.grade_level_id" :options="grade_levels" option-label="nama" option-value="id" class="w-full" placeholder="Pilih tingkat" :invalid="!!form.errors.grade_level_id" :class="{ 'animate-shake': shake.grade_level_id }" @animationend="onAnimEnd('grade_level_id')" />
                </div>
                <div class="min-w-48">
                    <label class="block text-sm font-medium mb-1">Jurusan *</label>
                    <Select v-model="form.department_id" :options="departments" option-label="nama" option-value="id" class="w-full" placeholder="Pilih jurusan" :invalid="!!form.errors.department_id" :class="{ 'animate-shake': shake.department_id }" @animationend="onAnimEnd('department_id')" />
                </div>
                <div class="min-w-48">
                    <label class="block text-sm font-medium mb-1">Kompetensi Keahlian</label>
                    <Select v-model="form.competency_skill_id" :options="filteredCompetencySkills" option-label="nama" option-value="id" class="w-full" placeholder="Pilih kompetensi (opsional)" :show-clear="true" :disabled="!form.department_id" :invalid="!!form.errors.competency_skill_id" :class="{ 'animate-shake': shake.competency_skill_id }" @animationend="onAnimEnd('competency_skill_id')" />
                </div>
                <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
            </div>
            <div v-if="generatedNama" class="mt-3 bg-primary/5 border border-primary/20 rounded-lg px-4 py-2 text-center inline-block" :class="{ 'animate-shake !border-red-500': shake.nama }" @animationend="onAnimEnd('nama')">
                <span class="text-xs text-muted-color block">Nama Kelas</span>
                <span class="text-lg font-bold text-primary">{{ generatedNama }}</span>
            </div>
        </form>

        <div class="flex items-center gap-2">
            <InputText v-model="search" placeholder="Cari..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!school_classes?.data?.length">
            <DataTable :value="school_classes?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (school_classes?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="nama" header="Nama Kelas" />
                <Column field="grade_level.nama" header="Tingkat" />
                <Column field="department.nama" header="Jurusan" />
                <Column field="competency_skill.nama" header="Kompetensi" />
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <div class="flex gap-1">
                            <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                                @click="router.get(`/school-classes/${data.id}/edit`)" />
                            <Button icon="pi pi-trash" severity="danger" outlined size="small"
                                @click="destroy(data.id)" />
                        </div>
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="school_classes?.data?.length">
            <span v-if="school_classes?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(school_classes.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ school_classes?.current_page ?? 1 }} / {{ school_classes?.last_page ?? 1 }}</span>
            <span v-if="school_classes?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(school_classes.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
