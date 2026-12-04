<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import Select from 'primevue/select';
import Button from 'primevue/button';
import FileUpload from 'primevue/fileupload';
import Image from 'primevue/image';
import { ref } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    gallery: Object,
});

const isEdit = !!props.gallery?.id;

const form = useForm({
    judul: props.gallery?.judul || '',
    deskripsi: props.gallery?.deskripsi || '',
    cover_img: null,
    status: props.gallery?.status || 'published',
});

const statusOptions = [
    { label: 'Draft', value: 'draft' },
    { label: 'Terbitkan', value: 'published' },
];

const submit = () => {
    const fd = new FormData();
    fd.append('judul', form.judul);
    fd.append('deskripsi', form.deskripsi);
    fd.append('status', form.status);
    if (form.cover_img) fd.append('cover_img', form.cover_img);

    if (isEdit) {
        fd.append('_method', 'PUT');
        router.post(`/website/galleries/${props.gallery.id}`, fd, {
            headers: { 'Content-Type': 'multipart/form-data' },
            onSuccess: () => router.get('/website/galleries'),
        });
    } else {
        router.post('/website/galleries', fd, {
            headers: { 'Content-Type': 'multipart/form-data' },
            onSuccess: () => router.get('/website/galleries'),
        });
    }
};

const coverPreview = ref(props.gallery?.cover_img ? '/storage/' + props.gallery.cover_img : null);
const onCoverSelect = (e) => {
    const file = e.files?.[0];
    if (file) {
        form.cover_img = file;
        coverPreview.value = URL.createObjectURL(file);
    }
};

// Image upload logic
const uploading = ref(false);
const uploadImage = (e) => {
    const file = e.files?.[0];
    if (!file || !isEdit) return;
    uploading.value = true;
    const fd = new FormData();
    fd.append('image', file);
    fd.append('caption', '');
    router.post(`/website/galleries/${props.gallery.id}/images`, fd, {
        headers: { 'Content-Type': 'multipart/form-data' },
        preserveState: true,
        onFinish: () => { uploading.value = false; },
    });
};

const deleteImage = (itemId) => {
    router.delete(`/website/galleries/${props.gallery.id}/images/${itemId}`, {
        preserveState: true,
    });
};
</script>

<template>
    <div class="max-w-2xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/website/galleries')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Galeri</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Judul *</label>
                <InputText v-model="form.judul" class="w-full" placeholder="Nama galeri" />
                <small v-if="form.errors.judul" class="text-red-500">{{ form.errors.judul }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <Textarea v-model="form.deskripsi" class="w-full" rows="3" placeholder="Deskripsi galeri..." />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Cover</label>
                <div v-if="coverPreview" class="mb-2">
                    <Image :src="coverPreview" alt="cover preview" width="160" preview />
                </div>
                <FileUpload mode="basic" accept="image/*" :maxFileSize="2097152" @select="onCoverSelect"
                    chooseLabel="Pilih Cover" />
                <small v-if="form.errors.cover_img" class="text-red-500 block mt-1">{{ form.errors.cover_img }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <Select v-model="form.status" :options="statusOptions" option-value="value" option-label="label" class="w-full" />
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>

        <!-- Image upload (only in edit mode) -->
        <div v-if="isEdit" class="mt-8">
            <h2 class="text-lg font-semibold mb-3">Galeri Gambar</h2>

            <div class="bg-surface-card rounded-xl border border-border p-6 mb-4">
                <FileUpload mode="basic" accept="image/*" :maxFileSize="5242880" @select="uploadImage"
                    chooseLabel="Tambah Gambar" :disabled="uploading" />
            </div>

            <div v-if="gallery.items?.length" class="grid grid-cols-4 gap-3">
                <div v-for="item in gallery.items" :key="item.id" class="relative group">
                    <Image :src="'/storage/' + item.image" alt="gallery" class="w-full h-32 object-cover rounded-lg" preview />
                    <div v-if="item.caption" class="text-xs text-text-secondary mt-1 truncate">{{ item.caption }}</div>
                    <Button icon="pi pi-trash" severity="danger" size="small" rounded
                        class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition-opacity"
                        @click="deleteImage(item.id)" />
                </div>
            </div>
            <p v-else class="text-text-secondary text-sm">Belum ada gambar.</p>
        </div>
    </div>
</template>
