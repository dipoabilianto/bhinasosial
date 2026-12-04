<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Select from 'primevue/select';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    schedule: Object,
    academic_years: Array,
    semesters: Array,
    study_groups: Array,
    subjects: Array,
    teachers: Array,
    rooms: Array,
    school_days: Array,
    lesson_hours: Array,
});

const isEdit = !!props.schedule?.id;

const form = useForm({
    academic_year_id: props.schedule?.academic_year_id || null,
    semester_id: props.schedule?.semester_id || null,
    study_group_id: props.schedule?.study_group_id || null,
    subject_id: props.schedule?.subject_id || null,
    teacher_id: props.schedule?.teacher_id || null,
    room_id: props.schedule?.room_id || null,
    school_day_id: props.schedule?.school_day_id || null,
    lesson_hour_id: props.schedule?.lesson_hour_id || null,
});

const submit = () => {
    if (isEdit) {
        form.put(`/schedules/${props.schedule.id}`);
    } else {
        form.post('/schedules');
    }
};
</script>

<template>
    <div class="max-w-2xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/schedules')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Jadwal Pelajaran</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Tahun Ajaran *</label>
                    <Select v-model="form.academic_year_id" :options="academic_years" option-value="id" option-label="nama" class="w-full"
                        placeholder="Pilih tahun ajaran" />
                    <small v-if="form.errors.academic_year_id" class="text-red-500">{{ form.errors.academic_year_id }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Semester *</label>
                    <Select v-model="form.semester_id" :options="semesters" option-value="id" option-label="nama" class="w-full"
                        placeholder="Pilih semester" />
                    <small v-if="form.errors.semester_id" class="text-red-500">{{ form.errors.semester_id }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Rombel *</label>
                    <Select v-model="form.study_group_id" :options="study_groups" option-value="id" option-label="nama" class="w-full"
                        placeholder="Pilih rombel" />
                    <small v-if="form.errors.study_group_id" class="text-red-500">{{ form.errors.study_group_id }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Mata Pelajaran *</label>
                    <Select v-model="form.subject_id" :options="subjects" option-value="id" option-label="nama" class="w-full"
                        placeholder="Pilih mapel" />
                    <small v-if="form.errors.subject_id" class="text-red-500">{{ form.errors.subject_id }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Guru *</label>
                    <Select v-model="form.teacher_id" :options="teachers" option-value="id" option-label="nama_lengkap"
                        class="w-full" placeholder="Pilih guru" />
                    <small v-if="form.errors.teacher_id" class="text-red-500">{{ form.errors.teacher_id }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Ruangan *</label>
                    <Select v-model="form.room_id" :options="rooms" option-value="id" option-label="nama" class="w-full"
                        placeholder="Pilih ruangan" />
                    <small v-if="form.errors.room_id" class="text-red-500">{{ form.errors.room_id }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Hari *</label>
                    <Select v-model="form.school_day_id" :options="school_days" option-value="id" option-label="hari" class="w-full"
                        placeholder="Pilih hari" />
                    <small v-if="form.errors.school_day_id" class="text-red-500">{{ form.errors.school_day_id }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jam Ke *</label>
                    <Select v-model="form.lesson_hour_id" :options="lesson_hours" option-value="id"
                        class="w-full" placeholder="Pilih jam">
                        <template #value="slotProps">
                            <span v-if="slotProps.value">
                                {{ lesson_hours.find(l => l.id === slotProps.value)?.jam_ke }}.
                                ({{ lesson_hours.find(l => l.id === slotProps.value)?.waktu_mulai }} -
                                {{ lesson_hours.find(l => l.id === slotProps.value)?.waktu_selesai }})
                            </span>
                            <span v-else class="text-muted-color">Pilih jam</span>
                        </template>
                        <template #option="slotProps">
                            {{ slotProps.option.jam_ke }}. ({{ slotProps.option.waktu_mulai }} -
                            {{ slotProps.option.waktu_selesai }})
                        </template>
                    </Select>
                    <small v-if="form.errors.lesson_hour_id" class="text-red-500">{{ form.errors.lesson_hour_id }}</small>
                </div>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
