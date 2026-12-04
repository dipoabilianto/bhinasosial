<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import Select from 'primevue/select';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    letter: Object,
    templates: Array,
});

const isEdit = !!props.letter?.id;

const form = useForm({
    template_id: props.letter?.template_id || null,
    tujuan: props.letter?.tujuan || '',
    perihal: props.letter?.perihal || '',
    konten: props.letter?.konten || '',
    jenis: props.letter?.jenis || null,
    tanggal_surat: props.letter?.tanggal_surat || '',
    status: props.letter?.status || 'draft',
});

const statusOptions = [
    { label: 'Draft', value: 'draft' },
    { label: 'Terkirim', value: 'terkirim' },
    { label: 'Arsip', value: 'arsip' },
];

const jenisOptions = [
    { label: 'Surat Keluar', value: 'keluar' },
    { label: 'Surat Masuk', value: 'masuk' },
    { label: 'Surat Keputusan', value: 'sk' },
    { label: 'Surat Edaran', value: 'edaran' },
    { label: 'Surat Tugas', value: 'tugas' },
    { label: 'Surat Undangan', value: 'undangan' },
];

const submit = () => {
    if (isEdit) {
        form.put(`/correspondence/letters/${props.letter.id}`);
    } else {
        form.post('/correspondence/letters');
    }
};
</script>

<template>
    <div class="max-w-2xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/correspondence/letters')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tulis' }} Surat</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Template</label>
                    <Select v-model="form.template_id" :options="templates" option-value="id" option-label="nama" class="w-full" placeholder="Pilih template" show-clear />
                    <small v-if="form.errors.template_id" class="text-red-500">{{ form.errors.template_id }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jenis</label>
                    <Select v-model="form.jenis" :options="jenisOptions" option-value="value" option-label="label" class="w-full" placeholder="Pilih jenis" />
                    <small v-if="form.errors.jenis" class="text-red-500">{{ form.errors.jenis }}</small>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Perihal *</label>
                <InputText v-model="form.perihal" class="w-full" placeholder="Perihal surat" />
                <small v-if="form.errors.perihal" class="text-red-500">{{ form.errors.perihal }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tujuan</label>
                <InputText v-model="form.tujuan" class="w-full" placeholder="Kepada..." />
                <small v-if="form.errors.tujuan" class="text-red-500">{{ form.errors.tujuan }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Konten *</label>
                <Textarea v-model="form.konten" class="w-full" rows="8" placeholder="Isi surat..." />
                <small v-if="form.errors.konten" class="text-red-500">{{ form.errors.konten }}</small>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Surat</label>
                    <InputText v-model="form.tanggal_surat" type="date" class="w-full" />
                    <small v-if="form.errors.tanggal_surat" class="text-red-500">{{ form.errors.tanggal_surat }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <Select v-model="form.status" :options="statusOptions" option-value="value" option-label="label" class="w-full" />
                    <small v-if="form.errors.status" class="text-red-500">{{ form.errors.status }}</small>
                </div>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
