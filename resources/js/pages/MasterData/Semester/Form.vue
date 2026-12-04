<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Select from 'primevue/select';
import InputText from 'primevue/inputtext';
import ToggleSwitch from 'primevue/toggleswitch';
import Button from 'primevue/button';
import { computed } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    semester: Object,
    academic_years: Array,
    existing_semesters: Object,
});

const isEdit = !!props.semester?.id;

const existingCount = computed(() => {
    if (!form.academic_year_id) return 0;
    return props.existing_semesters?.[form.academic_year_id] || 0;
});

const isComplete = computed(() => existingCount.value >= 2 && !isEdit);

const semesterLabel = computed(() => {
    if (!form.academic_year_id) return '';
    return existingCount.value === 0 ? 'Ganjil' : 'Genap';
});

const form = useForm({
    academic_year_id: props.semester?.academic_year_id || null,
    is_active: props.semester?.is_active ?? true,
    tanggal_mulai: props.semester?.tanggal_mulai
        ? props.semester.tanggal_mulai.substring(0, 10)
        : '',
    tanggal_selesai: props.semester?.tanggal_selesai
        ? props.semester.tanggal_selesai.substring(0, 10)
        : '',
});

const submit = () => {
    if (isComplete.value) return;
    if (isEdit) {
        form.put(`/semesters/${props.semester.id}`);
    } else {
        form.post('/semesters');
    }
};
</script>

<template>
    <div class="max-w-lg mx-auto">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/semesters')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Semester</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-5 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1.5">Tahun Akademik *</label>
                <Select v-model="form.academic_year_id" :options="academic_years" option-label="nama" option-value="id"
                    class="w-full" placeholder="Pilih tahun akademik" :disabled="isEdit" />
                <small v-if="form.errors.academic_year_id" class="text-red-500">{{ form.errors.academic_year_id }}</small>
            </div>

            <div v-if="form.academic_year_id" class="bg-primary/5 border border-primary/20 rounded-lg px-4 py-3">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-sm text-muted-color block">Semester</span>
                        <span v-if="isComplete" class="text-sm font-medium text-warning">Semua semester sudah lengkap</span>
                        <span v-else class="text-lg font-bold">{{ semesterLabel }}</span>
                    </div>
                    <span v-if="semesterLabel"
                        class="text-xs font-semibold px-2.5 py-1 rounded-full"
                        :class="semesterLabel === 'Ganjil'
                            ? 'bg-primary/10 text-primary'
                            : 'bg-warning/10 text-warning'">
                        Semester {{ semesterLabel === 'Ganjil' ? '1' : '2' }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Tanggal Mulai *</label>
                    <div class="relative">
                        <InputText v-model="form.tanggal_mulai" type="date" class="w-full" :disabled="isComplete" />
                    </div>
                    <small v-if="form.errors.tanggal_mulai" class="text-red-500">{{ form.errors.tanggal_mulai }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Tanggal Selesai *</label>
                    <div class="relative">
                        <InputText v-model="form.tanggal_selesai" type="date" class="w-full" :disabled="isComplete" />
                    </div>
                    <small v-if="form.errors.tanggal_selesai" class="text-red-500">{{ form.errors.tanggal_selesai }}</small>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <ToggleSwitch v-model="form.is_active" input-id="is_active" :disabled="isComplete" />
                <label for="is_active" class="text-sm font-medium">Aktif</label>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing"
                :disabled="isComplete" class="w-full" />
        </form>
    </div>
</template>
