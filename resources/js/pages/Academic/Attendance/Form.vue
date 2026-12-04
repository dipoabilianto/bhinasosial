<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Select from 'primevue/select';
import InputText from 'primevue/inputtext';
import DatePicker from 'primevue/datepicker';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    attendance: Object,
    schedules: Array,
});

const isEdit = !!props.attendance?.id;

const form = useForm({
    schedule_id: props.attendance?.schedule_id || null,
    student_id: props.attendance?.student_id || null,
    tanggal: props.attendance?.tanggal || null,
    status: props.attendance?.status || null,
    keterangan: props.attendance?.keterangan || '',
});

const statusOptions = [
    { label: 'Hadir', value: 'hadir' },
    { label: 'Izin', value: 'izin' },
    { label: 'Sakit', value: 'sakit' },
    { label: 'Alpha', value: 'alpha' },
];

const submit = () => {
    if (isEdit) {
        form.put(`/academic/attendances/${props.attendance.id}`);
    } else {
        form.post('/academic/attendances');
    }
};
</script>

<template>
    <div class="max-w-2xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/academic/attendances')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Absensi</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Jadwal *</label>
                    <Select v-model="form.schedule_id" :options="schedules" option-value="id"
                        :option-label="(s) => s?.study_group?.nama + ' - ' + s?.subject?.nama"
                        class="w-full" placeholder="Pilih jadwal" />
                    <small v-if="form.errors.schedule_id" class="text-red-500">{{ form.errors.schedule_id }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal *</label>
                    <DatePicker v-model="form.tanggal" dateFormat="dd/mm/yy" class="w-full" placeholder="Pilih tanggal" />
                    <small v-if="form.errors.tanggal" class="text-red-500">{{ form.errors.tanggal }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status *</label>
                    <Select v-model="form.status" :options="statusOptions" option-value="value" option-label="label"
                        class="w-full" placeholder="Pilih status" />
                    <small v-if="form.errors.status" class="text-red-500">{{ form.errors.status }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Keterangan</label>
                    <InputText v-model="form.keterangan" class="w-full" placeholder="Opsional" />
                    <small v-if="form.errors.keterangan" class="text-red-500">{{ form.errors.keterangan }}</small>
                </div>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
