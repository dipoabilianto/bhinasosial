<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Select from 'primevue/select';
import Textarea from 'primevue/textarea';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    achievement: Object,
});

const isEdit = !!props.achievement?.id;

const form = useForm({
    judul: props.achievement?.judul || '',
    jenis: props.achievement?.jenis || null,
    tingkat: props.achievement?.tingkat || null,
    tahun: props.achievement?.tahun || null,
    deskripsi: props.achievement?.deskripsi || '',
    status: props.achievement?.status || 'published',
});

const jenisOptions = [
    { label: 'Akademik', value: 'akademik' },
    { label: 'Non-Akademik', value: 'non-akademik' },
];

const tingkatOptions = [
    { label: 'Sekolah', value: 'sekolah' },
    { label: 'Kecamatan', value: 'kecamatan' },
    { label: 'Kabupaten/Kota', value: 'kabupaten' },
    { label: 'Provinsi', value: 'provinsi' },
    { label: 'Nasional', value: 'nasional' },
    { label: 'Internasional', value: 'internasional' },
];

const statusOptions = [
    { label: 'Draft', value: 'draft' },
    { label: 'Terbitkan', value: 'published' },
];

const submit = () => {
    if (isEdit) {
        form.put(`/website/achievements/${props.achievement.id}`);
    } else {
        form.post('/website/achievements');
    }
};
</script>

<template>
    <div class="max-w-2xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/website/achievements')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Prestasi</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Judul *</label>
                <InputText v-model="form.judul" class="w-full" placeholder="Masukkan judul prestasi" />
                <small v-if="form.errors.judul" class="text-red-500">{{ form.errors.judul }}</small>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Jenis</label>
                    <Select v-model="form.jenis" :options="jenisOptions" option-value="value" option-label="label" class="w-full" placeholder="Pilih jenis" show-clear />
                    <small v-if="form.errors.jenis" class="text-red-500">{{ form.errors.jenis }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tingkat</label>
                    <Select v-model="form.tingkat" :options="tingkatOptions" option-value="value" option-label="label" class="w-full" placeholder="Pilih tingkat" show-clear />
                    <small v-if="form.errors.tingkat" class="text-red-500">{{ form.errors.tingkat }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tahun</label>
                    <InputNumber v-model="form.tahun" class="w-full" :min="2000" :max="2099" />
                    <small v-if="form.errors.tahun" class="text-red-500">{{ form.errors.tahun }}</small>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <Textarea v-model="form.deskripsi" class="w-full" rows="4" placeholder="Deskripsi prestasi..." />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <Select v-model="form.status" :options="statusOptions" option-value="value" option-label="label" class="w-full" />
                <small v-if="form.errors.status" class="text-red-500">{{ form.errors.status }}</small>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
