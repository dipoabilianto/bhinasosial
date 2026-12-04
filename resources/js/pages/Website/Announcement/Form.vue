<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import Select from 'primevue/select';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    announcement: Object,
});

const isEdit = !!props.announcement?.id;

const form = useForm({
    judul: props.announcement?.judul || '',
    konten: props.announcement?.konten || '',
    target_role: props.announcement?.target_role || null,
    status: props.announcement?.status || 'published',
    published_at: props.announcement?.published_at || '',
});

const statusOptions = [
    { label: 'Draft', value: 'draft' },
    { label: 'Terbitkan', value: 'published' },
];

const roleOptions = [
    { label: 'Semua Pengguna', value: null },
    { label: 'Super Admin', value: 'super_admin' },
    { label: 'Admin Sekolah', value: 'admin_sekolah' },
    { label: 'Operator', value: 'operator' },
    { label: 'Guru', value: 'guru' },
    { label: 'Wali Kelas', value: 'wali_kelas' },
    { label: 'Siswa', value: 'siswa' },
    { label: 'Orang Tua', value: 'orang_tua' },
];

const submit = () => {
    if (isEdit) {
        form.put(`/website/announcements/${props.announcement.id}`);
    } else {
        form.post('/website/announcements');
    }
};
</script>

<template>
    <div class="max-w-2xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/website/announcements')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Pengumuman</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Judul *</label>
                <InputText v-model="form.judul" class="w-full" placeholder="Judul pengumuman" />
                <small v-if="form.errors.judul" class="text-red-500">{{ form.errors.judul }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Konten *</label>
                <Textarea v-model="form.konten" class="w-full" rows="5" placeholder="Isi pengumuman..." />
                <small v-if="form.errors.konten" class="text-red-500">{{ form.errors.konten }}</small>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Target Role</label>
                    <Select v-model="form.target_role" :options="roleOptions" option-value="value" option-label="label" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <Select v-model="form.status" :options="statusOptions" option-value="value" option-label="label" class="w-full" />
                </div>
            </div>

            <div v-if="form.status === 'published'">
                <label class="block text-sm font-medium mb-1">Jadwalkan Publikasi (opsional)</label>
                <InputText v-model="form.published_at" type="datetime-local" class="w-full" />
                <small class="text-muted-color">Kosongi untuk publikasi segera</small>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
