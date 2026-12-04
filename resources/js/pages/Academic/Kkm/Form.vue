<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Select from 'primevue/select';
import InputNumber from 'primevue/inputnumber';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    kkm: Object,
    subjects: Array,
    grade_levels: Array,
});

const isEdit = !!props.kkm?.id;

const form = useForm({
    subject_id: props.kkm?.subject_id || null,
    grade_level_id: props.kkm?.grade_level_id || null,
    nilai: props.kkm?.nilai || null,
});

const submit = () => {
    if (isEdit) {
        form.put(`/academic/kkms/${props.kkm.id}`);
    } else {
        form.post('/academic/kkms');
    }
};
</script>

<template>
    <div class="max-w-lg">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/academic/kkms')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} KKM</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Mata Pelajaran *</label>
                <Select v-model="form.subject_id" :options="subjects" option-label="nama" option-value="id" class="w-full" placeholder="Pilih mata pelajaran" />
                <small v-if="form.errors.subject_id" class="text-red-500">{{ form.errors.subject_id }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tingkat *</label>
                <Select v-model="form.grade_level_id" :options="grade_levels" option-label="nama" option-value="id" class="w-full" placeholder="Pilih tingkat" />
                <small v-if="form.errors.grade_level_id" class="text-red-500">{{ form.errors.grade_level_id }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nilai KKM *</label>
                <InputNumber v-model="form.nilai" class="w-full" :min="0" :max="100" />
                <small v-if="form.errors.nilai" class="text-red-500">{{ form.errors.nilai }}</small>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
