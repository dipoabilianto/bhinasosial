<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Select from 'primevue/select';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    wave: Object,
});

const isEdit = !!props.wave?.id;

const form = useForm({
    nama: props.wave?.nama || '',
    tanggal_mulai: props.wave?.tanggal_mulai || '',
    tanggal_selesai: props.wave?.tanggal_selesai || '',
    jalur: props.wave?.jalur || null,
    kuota: props.wave?.kuota ?? 0,
    status: props.wave?.status || 'aktif',
});

const jalurOptions = [
    { label: 'Zonasi', value: 'zonasi' },
    { label: 'Prestasi', value: 'prestasi' },
    { label: 'Afirmasi', value: 'afirmasi' },
    { label: 'Mutasi', value: 'mutasi' },
    { label: 'Mandiri', value: 'mandiri' },
    { label: 'Tahfidz', value: 'tahfidz' },
];

const statusOptions = [
    { label: 'Aktif', value: 'aktif' },
    { label: 'Nonaktif', value: 'nonaktif' },
];

const submit = () => {
    if (isEdit) {
        form.put(`/ppdb/waves/${props.wave.id}`);
    } else {
        form.post('/ppdb/waves');
    }
};
</script>

<template>
    <div class="max-w-2xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/ppdb/waves')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Gelombang</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Nama Gelombang *</label>
                <InputText v-model="form.nama" class="w-full" placeholder="Gelombang 1" />
                <small v-if="form.errors.nama" class="text-red-500">{{ form.errors.nama }}</small>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Mulai *</label>
                    <InputText v-model="form.tanggal_mulai" type="date" class="w-full" />
                    <small v-if="form.errors.tanggal_mulai" class="text-red-500">{{ form.errors.tanggal_mulai }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Selesai *</label>
                    <InputText v-model="form.tanggal_selesai" type="date" class="w-full" />
                    <small v-if="form.errors.tanggal_selesai" class="text-red-500">{{ form.errors.tanggal_selesai }}</small>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Jalur *</label>
                    <Select v-model="form.jalur" :options="jalurOptions" option-value="value" option-label="label" class="w-full" placeholder="Pilih jalur" />
                    <small v-if="form.errors.jalur" class="text-red-500">{{ form.errors.jalur }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Kuota</label>
                    <InputNumber v-model="form.kuota" class="w-full" :min="0" />
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <Select v-model="form.status" :options="statusOptions" option-value="value" option-label="label" class="w-full" />
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
