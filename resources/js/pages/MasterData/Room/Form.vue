<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Select from 'primevue/select';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    room: Object,
});

const isEdit = !!props.room?.id;

const tipeOptions = [
    { label: 'Kelas', value: 'kelas' },
    { label: 'Lab', value: 'lab' },
    { label: 'Perpustakaan', value: 'perpus' },
    { label: 'Aula', value: 'aula' },
    { label: 'Ruang Guru', value: 'ruang_guru' },
    { label: 'Kantor', value: 'kantor' },
    { label: 'Masjid', value: 'masjid' },
    { label: 'Lainnya', value: 'lainnya' },
];

const form = useForm({
    kode: props.room?.kode || '',
    nama: props.room?.nama || '',
    tipe: props.room?.tipe || 'kelas',
    kapasitas: props.room?.kapasitas || null,
});

const submit = () => {
    if (isEdit) {
        form.put(`/rooms/${props.room.id}`);
    } else {
        form.post('/rooms');
    }
};
</script>

<template>
    <div class="max-w-lg">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/rooms')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Ruangan</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Kode *</label>
                <InputText v-model="form.kode" class="w-full" placeholder="RM-001" />
                <small v-if="form.errors.kode" class="text-red-500">{{ form.errors.kode }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nama *</label>
                <InputText v-model="form.nama" class="w-full" placeholder="Ruang Kelas 10A" />
                <small v-if="form.errors.nama" class="text-red-500">{{ form.errors.nama }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tipe *</label>
                <Select v-model="form.tipe" :options="tipeOptions" option-label="label" option-value="value" class="w-full" />
                <small v-if="form.errors.tipe" class="text-red-500">{{ form.errors.tipe }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Kapasitas</label>
                <InputNumber v-model="form.kapasitas" class="w-full" :min="0" />
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
