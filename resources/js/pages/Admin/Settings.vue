<script setup>
import { useForm } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    seo: Object,
});

const form = useForm({
    seo_meta_title: props.seo?.meta_title || '',
    seo_meta_description: props.seo?.meta_description || '',
    seo_og_image: props.seo?.og_image || '',
});

const submit = () => {
    form.post('/admin/settings', {
        preserveScroll: true,
    });
};
</script>

<template>
    <div class="space-y-6 max-w-2xl">
        <h1 class="text-2xl font-bold">Pengaturan</h1>

        <div class="bg-surface-card rounded-xl border border-border p-6 shadow-card space-y-4">
            <div class="flex items-center gap-2">
                <i class="pi pi-key text-primary text-xl"></i>
                <span class="font-semibold text-lg">Lisensi PrimeUI</span>
            </div>
            <div class="flex items-center gap-2 text-sm text-emerald-600 dark:text-emerald-400">
                <i class="pi pi-check-circle text-lg"></i>
                <span>License key terpasang melalui konfigurasi server.</span>
            </div>
            <p class="text-sm text-muted-color">
                Lisensi dikelola lewat file <code class="text-xs bg-surface-hover px-1.5 py-0.5 rounded">.env</code>.
            </p>
        </div>

        <form @submit.prevent="submit" class="bg-surface-card rounded-xl border border-border p-6 shadow-card space-y-4">
            <div class="flex items-center gap-2">
                <i class="pi pi-search text-primary text-xl"></i>
                <span class="font-semibold text-lg">SEO</span>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Meta Title (Default)</label>
                <InputText v-model="form.seo_meta_title" class="w-full" placeholder="Nama Sekolah - Tagline" />
                <small v-if="form.errors.seo_meta_title" class="text-red-500">{{ form.errors.seo_meta_title }}</small>
                <small v-else class="text-muted-color">Judul halaman untuk homepage dan halaman publik tanpa judul spesifik</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Meta Description</label>
                <Textarea v-model="form.seo_meta_description" class="w-full" rows="2" placeholder="Deskripsi singkat sekolah..." />
                <small v-if="form.errors.seo_meta_description" class="text-red-500">{{ form.errors.seo_meta_description }}</small>
                <small v-else class="text-muted-color">Deskripsi yang muncul di hasil pencarian (max 500 karakter)</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">OG Image URL</label>
                <InputText v-model="form.seo_og_image" class="w-full" placeholder="https://..." />
                <small v-if="form.errors.seo_og_image" class="text-red-500">{{ form.errors.seo_og_image }}</small>
                <small v-else class="text-muted-color">URL gambar untuk preview saat dibagikan di media sosial</small>
            </div>

            <Button type="submit" label="Simpan SEO" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
