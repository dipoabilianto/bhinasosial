<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import Select from 'primevue/select';
import ToggleSwitch from 'primevue/toggleswitch';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    employee: Object,
});

const isEdit = !!props.employee?.id;

const genderOptions = [
    { label: 'Laki-laki', value: 'L' },
    { label: 'Perempuan', value: 'P' },
];

const form = useForm({
    nik: props.employee?.nik || '',
    nama_lengkap: props.employee?.nama_lengkap || '',
    tempat_lahir: props.employee?.tempat_lahir || '',
    tanggal_lahir: props.employee?.tanggal_lahir || '',
    jenis_kelamin: props.employee?.jenis_kelamin || 'L',
    jabatan: props.employee?.jabatan || '',
    alamat: props.employee?.alamat || '',
    telepon: props.employee?.telepon || '',
    email: props.employee?.email || '',
    status: props.employee?.status ?? true,
});

const submit = () => {
    if (isEdit) {
        form.put(`/employees/${props.employee.id}`);
    } else {
        form.post('/employees');
    }
};
</script>

<template>
    <div class="max-w-lg">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/employees')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Karyawan</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">NIK *</label>
                <InputText v-model="form.nik" class="w-full" />
                <small v-if="form.errors.nik" class="text-red-500">{{ form.errors.nik }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nama Lengkap *</label>
                <InputText v-model="form.nama_lengkap" class="w-full" />
                <small v-if="form.errors.nama_lengkap" class="text-red-500">{{ form.errors.nama_lengkap }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tempat Lahir</label>
                <InputText v-model="form.tempat_lahir" class="w-full" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Lahir</label>
                <InputText v-model="form.tanggal_lahir" class="w-full" type="date" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Jenis Kelamin *</label>
                <Select v-model="form.jenis_kelamin" :options="genderOptions" option-label="label" option-value="value" class="w-full" />
                <small v-if="form.errors.jenis_kelamin" class="text-red-500">{{ form.errors.jenis_kelamin }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Jabatan *</label>
                <InputText v-model="form.jabatan" class="w-full" placeholder="Tata Usaha, Bendahara, ..." />
                <small v-if="form.errors.jabatan" class="text-red-500">{{ form.errors.jabatan }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Alamat</label>
                <Textarea v-model="form.alamat" class="w-full" rows="3" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Telepon</label>
                <InputText v-model="form.telepon" class="w-full" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <InputText v-model="form.email" class="w-full" type="email" />
            </div>

            <div class="flex items-center gap-2">
                <ToggleSwitch v-model="form.status" input-id="status" />
                <label for="status" class="text-sm">Aktif</label>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
