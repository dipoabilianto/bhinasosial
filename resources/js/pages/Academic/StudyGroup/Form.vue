<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Select from 'primevue/select';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    study_group: Object,
    academic_years: { type: Array, default: () => [] },
    school_classes: { type: Array, default: () => [] },
    teachers: { type: Array, default: () => [] },
});

const isEdit = !!props.study_group?.id;

const form = useForm({
    academic_year_id: props.study_group?.academic_year_id || null,
    school_class_id: props.study_group?.school_class_id || null,
    teacher_id: props.study_group?.teacher_id || null,
    kapasitas: props.study_group?.kapasitas || 36,
});

const submit = () => {
    if (isEdit) {
        form.put(`/study-groups/${props.study_group.id}`);
    } else {
        form.post('/study-groups');
    }
};
</script>

<template>
    <div class="max-w-2xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/study-groups')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Rombongan Belajar</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Tahun Ajaran *</label>
                <Select v-model="form.academic_year_id" :options="academic_years" option-value="id" option-label="nama" class="w-full"
                    placeholder="Pilih tahun ajaran" />
                <small v-if="form.errors.academic_year_id" class="text-red-500">{{ form.errors.academic_year_id }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Kelas *</label>
                <Select v-model="form.school_class_id" :options="school_classes" option-value="id" class="w-full"
                    placeholder="Pilih kelas (Tingkat - Nama)">
                    <template #value="slotProps">
                        <span v-if="slotProps.value">
                            {{ school_classes.find(c => c.id === slotProps.value)?.nama }}
                            ({{ school_classes.find(c => c.id === slotProps.value)?.grade_level?.tingkat }})
                        </span>
                        <span v-else class="text-muted-color">Pilih kelas</span>
                    </template>
                    <template #option="slotProps">
                        {{ slotProps.option.nama }} ({{ slotProps.option.grade_level?.tingkat }})
                    </template>
                </Select>
                <small v-if="form.errors.school_class_id" class="text-red-500">{{ form.errors.school_class_id }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Wali Kelas</label>
                <Select v-model="form.teacher_id" :options="teachers" option-value="id" option-label="nama_lengkap" class="w-full"
                    placeholder="Pilih wali kelas (opsional)" :showClear="true" />
                <small v-if="form.errors.teacher_id" class="text-red-500">{{ form.errors.teacher_id }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Kapasitas</label>
                <InputNumber v-model="form.kapasitas" class="w-full" :min="1" :max="100" />
                <small v-if="form.errors.kapasitas" class="text-red-500">{{ form.errors.kapasitas }}</small>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
