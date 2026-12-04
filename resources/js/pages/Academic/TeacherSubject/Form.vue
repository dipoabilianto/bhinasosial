<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Select from 'primevue/select';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    teacher_subject: Object,
    academic_years: Array,
    teachers: Array,
    subjects: Array,
});

const isEdit = !!props.teacher_subject?.id;

const form = useForm({
    academic_year_id: props.teacher_subject?.academic_year_id || null,
    teacher_id: props.teacher_subject?.teacher_id || null,
    subject_id: props.teacher_subject?.subject_id || null,
});

const submit = () => {
    if (isEdit) {
        form.put(`/academic/teacher-subjects/${props.teacher_subject.id}`);
    } else {
        form.post('/academic/teacher-subjects');
    }
};
</script>

<template>
    <div class="max-w-lg">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/academic/teacher-subjects')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Pengampu</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Tahun Akademik *</label>
                <Select v-model="form.academic_year_id" :options="academic_years" option-label="nama" option-value="id" class="w-full" placeholder="Pilih tahun akademik" />
                <small v-if="form.errors.academic_year_id" class="text-red-500">{{ form.errors.academic_year_id }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Guru *</label>
                <Select v-model="form.teacher_id" :options="teachers" option-label="nama_lengkap" option-value="id" class="w-full" placeholder="Pilih guru" filter />
                <small v-if="form.errors.teacher_id" class="text-red-500">{{ form.errors.teacher_id }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Mata Pelajaran *</label>
                <Select v-model="form.subject_id" :options="subjects" option-label="nama" option-value="id" class="w-full" placeholder="Pilih mata pelajaran" />
                <small v-if="form.errors.subject_id" class="text-red-500">{{ form.errors.subject_id }}</small>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
