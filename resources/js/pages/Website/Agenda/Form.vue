<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import Textarea from 'primevue/textarea';
import Button from 'primevue/button';
import DatePicker from 'primevue/datepicker';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    agenda: Object,
});

const isEdit = !!props.agenda?.id;

const form = useForm({
    judul: props.agenda?.judul || '',
    tanggal_mulai: props.agenda?.tanggal_mulai || null,
    tanggal_selesai: props.agenda?.tanggal_selesai || null,
    jam: props.agenda?.jam || null,
    lokasi: props.agenda?.lokasi || '',
    deskripsi: props.agenda?.deskripsi || '',
    status: props.agenda?.status || 'published',
});

const statusOptions = [
    { label: 'Draft', value: 'draft' },
    { label: 'Terbitkan', value: 'published' },
];

const submit = () => {
    if (isEdit) {
        form.put(`/website/agendas/${props.agenda.id}`);
    } else {
        form.post('/website/agendas');
    }
};
</script>

<template>
    <div class="max-w-2xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/website/agendas')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Agenda</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Judul *</label>
                <InputText v-model="form.judul" class="w-full" placeholder="Masukkan judul agenda" />
                <small v-if="form.errors.judul" class="text-red-500">{{ form.errors.judul }}</small>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Mulai *</label>
                    <DatePicker v-model="form.tanggal_mulai" dateFormat="dd/mm/yy" class="w-full" />
                    <small v-if="form.errors.tanggal_mulai" class="text-red-500">{{ form.errors.tanggal_mulai }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Selesai</label>
                    <DatePicker v-model="form.tanggal_selesai" dateFormat="dd/mm/yy" class="w-full" />
                    <small v-if="form.errors.tanggal_selesai" class="text-red-500">{{ form.errors.tanggal_selesai }}</small>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Jam</label>
                    <InputText v-model="form.jam" class="w-full" placeholder="08:00" />
                    <small v-if="form.errors.jam" class="text-red-500">{{ form.errors.jam }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Lokasi</label>
                    <InputText v-model="form.lokasi" class="w-full" placeholder="Lokasi kegiatan" />
                    <small v-if="form.errors.lokasi" class="text-red-500">{{ form.errors.lokasi }}</small>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <Textarea v-model="form.deskripsi" class="w-full" rows="4" placeholder="Deskripsi agenda..." />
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
