<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import Textarea from 'primevue/textarea';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    post: Object,
});

const isEdit = !!props.post?.id;

const form = useForm({
    judul: props.post?.judul || '',
    konten: props.post?.konten || '',
    kategori: props.post?.kategori || null,
    status: props.post?.status || 'draft',
    publish_at: props.post?.publish_at || null,
    meta_title: props.post?.meta_title || '',
    meta_description: props.post?.meta_description || '',
});

const statusOptions = [
    { label: 'Draft', value: 'draft' },
    { label: 'Terbitkan', value: 'published' },
];

const kategoriOptions = [
    { label: 'Umum', value: 'umum' },
    { label: 'Akademik', value: 'akademik' },
    { label: 'Prestasi', value: 'prestasi' },
    { label: 'Pengumuman', value: 'pengumuman' },
];

const submit = () => {
    if (isEdit) {
        form.put(`/website/posts/${props.post.id}`);
    } else {
        form.post('/website/posts');
    }
};
</script>

<template>
    <div class="max-w-3xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/website/posts')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Berita</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Judul *</label>
                <InputText v-model="form.judul" class="w-full" placeholder="Masukkan judul berita" />
                <small v-if="form.errors.judul" class="text-red-500">{{ form.errors.judul }}</small>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Kategori</label>
                    <Select v-model="form.kategori" :options="kategoriOptions" option-value="value" option-label="label"
                        class="w-full" placeholder="Pilih kategori" show-clear />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <Select v-model="form.status" :options="statusOptions" option-value="value" option-label="label"
                        class="w-full" />
                    <small v-if="form.errors.status" class="text-red-500">{{ form.errors.status }}</small>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Konten *</label>
                <Textarea v-model="form.konten" class="w-full" rows="12" placeholder="Tulis konten berita..." />
                <small v-if="form.errors.konten" class="text-red-500">{{ form.errors.konten }}</small>
            </div>

            <div class="border-t border-border pt-4">
                <h3 class="font-semibold mb-3">SEO</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium mb-1">Meta Title</label>
                        <InputText v-model="form.meta_title" class="w-full" placeholder="Kosongi untuk menggunakan judul" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Meta Description</label>
                        <Textarea v-model="form.meta_description" class="w-full" rows="2" placeholder="Deskripsi untuk hasil pencarian..." />
                    </div>
                </div>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
