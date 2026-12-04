<script setup>
import { useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import Button from 'primevue/button';
import FileUpload from 'primevue/fileupload';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    download: Object,
});

const isEdit = !!props.download?.id;

const form = useForm({
    judul: props.download?.judul || '',
    file: null,
    kategori: props.download?.kategori || null,
    status: props.download?.status || 'published',
});

const statusOptions = [
    { label: 'Draft', value: 'draft' },
    { label: 'Terbitkan', value: 'published' },
];

const kategoriOptions = [
    { label: 'Dokumen Sekolah', value: 'dokumen-sekolah' },
    { label: 'Formulir', value: 'formulir' },
    { label: 'Materi Pelajaran', value: 'materi' },
    { label: 'Brosur', value: 'brosur' },
    { label: 'Lainnya', value: 'lainnya' },
];

const currentFile = ref(props.download?.file ? props.download.judul + '.' + props.download.format : null);

const onFileSelect = (e) => {
    const file = e.files?.[0];
    if (file) {
        form.file = file;
        currentFile.value = file.name;
    }
};

const submit = () => {
    const fd = new FormData();
    fd.append('judul', form.judul);
    fd.append('kategori', form.kategori || '');
    fd.append('status', form.status);
    if (form.file) fd.append('file', form.file);

    if (isEdit) {
        fd.append('_method', 'PUT');
        router.post(`/website/downloads/${props.download.id}`, fd, {
            headers: { 'Content-Type': 'multipart/form-data' },
            onSuccess: () => router.get('/website/downloads'),
        });
    } else {
        router.post('/website/downloads', fd, {
            headers: { 'Content-Type': 'multipart/form-data' },
            onSuccess: () => router.get('/website/downloads'),
        });
    }
};
</script>

<template>
    <div class="max-w-2xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/website/downloads')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Download</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Judul *</label>
                <InputText v-model="form.judul" class="w-full" placeholder="Nama file" />
                <small v-if="form.errors.judul" class="text-red-500">{{ form.errors.judul }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">File *</label>
                <div v-if="currentFile" class="mb-2 text-sm text-text-secondary">
                    <i class="pi pi-file mr-1"></i> {{ currentFile }}
                </div>
                <FileUpload mode="basic" :maxFileSize="10485760" @select="onFileSelect"
                    chooseLabel="Pilih File" />
                <small class="text-muted-color block mt-1">Maks 10MB. Format: PDF, DOC, XLS, ZIP, dll.</small>
                <small v-if="form.errors.file" class="text-red-500 block mt-1">{{ form.errors.file }}</small>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Kategori</label>
                    <Select v-model="form.kategori" :options="kategoriOptions" option-value="value" option-label="label" class="w-full" placeholder="Pilih" show-clear />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <Select v-model="form.status" :options="statusOptions" option-value="value" option-label="label" class="w-full" />
                </div>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
