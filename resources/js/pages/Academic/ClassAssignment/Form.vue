<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Select from 'primevue/select';
import InputText from 'primevue/inputtext';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    assignment: Object,
    study_groups: Array,
    students: Array,
});

const isEdit = !!props.assignment?.id;

const form = useForm({
    study_group_id: props.assignment?.study_group_id || null,
    student_id: props.assignment?.student_id || null,
    tanggal_masuk: props.assignment?.tanggal_masuk || '',
});

const submit = () => {
    if (isEdit) {
        form.put(`/class-assignments/${props.assignment.id}`);
    } else {
        form.post('/class-assignments');
    }
};
</script>

<template>
    <div class="max-w-lg">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/class-assignments')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Penempatan Siswa</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Rombel *</label>
                <Select v-model="form.study_group_id" :options="study_groups" option-label="nama" option-value="id" class="w-full" placeholder="Pilih rombel" />
                <small v-if="form.errors.study_group_id" class="text-red-500">{{ form.errors.study_group_id }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Siswa *</label>
                <Select v-model="form.student_id" :options="students" option-label="nama_lengkap" option-value="id" class="w-full" placeholder="Pilih siswa" filter />
                <small v-if="form.errors.student_id" class="text-red-500">{{ form.errors.student_id }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Masuk</label>
                <InputText v-model="form.tanggal_masuk" class="w-full" type="date" />
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
