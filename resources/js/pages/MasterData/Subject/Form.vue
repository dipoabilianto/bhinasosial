<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Select from 'primevue/select';
import ToggleSwitch from 'primevue/toggleswitch';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    subject: Object,
    departments: Array,
});

const isEdit = !!props.subject?.id;

const form = useForm({
    kode: props.subject?.kode || '',
    nama: props.subject?.nama || '',
    department_id: props.subject?.department_id || null,
    jenis: props.subject?.jenis || null,
    jam_per_minggu: props.subject?.jam_per_minggu ?? 0,
    is_praktik: props.subject?.is_praktik || false,
});

const jenisOptions = [
    { label: 'Nasional', value: 'nasional' },
    { label: 'Lokal', value: 'lokal' },
    { label: 'Peminatan', value: 'peminatan' },
];

const submit = () => {
    if (isEdit) {
        form.put(`/subjects/${props.subject.id}`);
    } else {
        form.post('/subjects');
    }
};
</script>

<template>
    <div class="max-w-lg">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/subjects')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Mata Pelajaran</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Kode *</label>
                <InputText v-model="form.kode" class="w-full" placeholder="MPL-001" />
                <small v-if="form.errors.kode" class="text-red-500">{{ form.errors.kode }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nama Mata Pelajaran *</label>
                <InputText v-model="form.nama" class="w-full" />
                <small v-if="form.errors.nama" class="text-red-500">{{ form.errors.nama }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Jurusan</label>
                <Select v-model="form.department_id" :options="departments" option-value="id" option-label="nama"
                    class="w-full" placeholder="Pilih jurusan" show-clear />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Jenis *</label>
                <Select v-model="form.jenis" :options="jenisOptions" option-value="value" option-label="label"
                    class="w-full" placeholder="Pilih jenis" />
                <small v-if="form.errors.jenis" class="text-red-500">{{ form.errors.jenis }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Jam per Minggu *</label>
                <InputNumber v-model="form.jam_per_minggu" class="w-full" :min="0" :max="40" />
            </div>

            <div class="flex items-center gap-2">
                <ToggleSwitch v-model="form.is_praktik" />
                <label class="text-sm">Pelajaran Praktik</label>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
