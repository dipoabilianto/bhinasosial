<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Select from 'primevue/select';
import Button from 'primevue/button';
import { computed } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    school_class: Object,
    grade_levels: Array,
    departments: Array,
    competency_skills: Array,
    class_counts: Object,
});

const isEdit = !!props.school_class?.id;

const gradeLevel = computed(() =>
    props.grade_levels?.find(g => g.id === form.grade_level_id)
);

const selectedDepartment = computed(() =>
    props.departments?.find(d => d.id === form.department_id)
);

const filteredCompetencySkills = computed(() =>
    props.competency_skills?.filter(c => c.department_id === form.department_id) || []
);

const selectedCompetencySkill = computed(() =>
    props.competency_skills?.find(c => c.id === form.competency_skill_id)
);

const generatedNama = computed(() => {
    if (!form.grade_level_id) return '';
    const tingkat = gradeLevel.value?.nama || '';
    const kode = selectedDepartment.value?.kode || '';
    const key = `${form.grade_level_id}_${form.department_id || 0}`;
    const existing = props.class_counts?.[key] || 0;
    const seq = isEdit ? existing : existing + 1;
    return trim(`${tingkat} ${kode} ${seq}`);
});

const form = useForm({
    grade_level_id: props.school_class?.grade_level_id || null,
    department_id: props.school_class?.department_id || null,
    competency_skill_id: props.school_class?.competency_skill_id || null,
});

const submit = () => {
    const method = isEdit ? form.put(`/school-classes/${props.school_class.id}`) : form.post('/school-classes');
};

function trim(str) {
    return str.replace(/\s+/g, ' ').trim();
}
</script>

<template>
    <div class="max-w-lg">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/school-classes')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Kelas</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Tingkat *</label>
                <Select v-model="form.grade_level_id" :options="grade_levels" option-label="nama" option-value="id" class="w-full" placeholder="Pilih tingkat" />
                <small v-if="form.errors.grade_level_id" class="text-red-500">{{ form.errors.grade_level_id }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Jurusan *</label>
                <Select v-model="form.department_id" :options="departments" option-label="nama" option-value="id" class="w-full" placeholder="Pilih jurusan" :show-clear="false" />
                <small v-if="form.errors.department_id" class="text-red-500">{{ form.errors.department_id }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Kompetensi Keahlian</label>
                <Select v-model="form.competency_skill_id" :options="filteredCompetencySkills" option-label="nama" option-value="id" class="w-full" placeholder="Pilih kompetensi (opsional)" :show-clear="true" :disabled="!form.department_id" />
                <small v-if="form.errors.competency_skill_id" class="text-red-500">{{ form.errors.competency_skill_id }}</small>
            </div>

            <div v-if="generatedNama" class="bg-primary/5 border border-primary/20 rounded-lg px-4 py-3 text-center">
                <span class="text-sm text-muted-color block">Nama Kelas</span>
                <p class="text-xl font-bold text-primary">{{ generatedNama }}</p>
            </div>

            <small v-if="form.errors.nama" class="text-red-500 block">{{ form.errors.nama }}</small>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" class="w-full" />
        </form>
    </div>
</template>
