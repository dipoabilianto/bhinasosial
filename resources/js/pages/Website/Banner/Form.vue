<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Textarea from 'primevue/textarea';
import Select from 'primevue/select';
import Button from 'primevue/button';
import FileUpload from 'primevue/fileupload';
import Image from 'primevue/image';
import { ref } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    banner: Object,
});

const isEdit = !!props.banner?.id;

const form = useForm({
    judul: props.banner?.judul || '',
    subjudul: props.banner?.subjudul || '',
    deskripsi: props.banner?.deskripsi || '',
    link: props.banner?.link || '',
    tombol_teks: props.banner?.tombol_teks || '',
    gambar: null,
    gambar_mobile: null,
    urutan: props.banner?.urutan ?? 0,
    status: props.banner?.status || 'published',
});

const statusOptions = [
    { label: 'Draft', value: 'draft' },
    { label: 'Terbitkan', value: 'published' },
];

const submit = () => {
    const fd = new FormData();
    fd.append('judul', form.judul);
    fd.append('subjudul', form.subjudul);
    fd.append('deskripsi', form.deskripsi);
    fd.append('link', form.link);
    fd.append('tombol_teks', form.tombol_teks);
    fd.append('urutan', String(form.urutan));
    fd.append('status', form.status);
    if (form.gambar) fd.append('gambar', form.gambar);
    if (form.gambar_mobile) fd.append('gambar_mobile', form.gambar_mobile);

    if (isEdit) {
        fd.append('_method', 'PUT');
        router.post(`/website/banners/${props.banner.id}`, fd, {
            headers: { 'Content-Type': 'multipart/form-data' },
            onSuccess: () => router.get('/website/banners'),
        });
    } else {
        router.post('/website/banners', fd, {
            headers: { 'Content-Type': 'multipart/form-data' },
            onSuccess: () => router.get('/website/banners'),
        });
    }
};

const imgPreview = ref(props.banner?.gambar ? '/storage/' + props.banner.gambar : null);
const mobileImgPreview = ref(props.banner?.gambar_mobile ? '/storage/' + props.banner.gambar_mobile : null);

const onImgSelect = (e) => {
    const file = e.files?.[0];
    if (file) {
        form.gambar = file;
        imgPreview.value = URL.createObjectURL(file);
    }
};
const onMobileImgSelect = (e) => {
    const file = e.files?.[0];
    if (file) {
        form.gambar_mobile = file;
        mobileImgPreview.value = URL.createObjectURL(file);
    }
};
</script>

<template>
    <div class="max-w-2xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/website/banners')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Banner</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Judul *</label>
                <InputText v-model="form.judul" class="w-full" placeholder="Judul banner" />
                <small v-if="form.errors.judul" class="text-red-500">{{ form.errors.judul }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Subjudul</label>
                <InputText v-model="form.subjudul" class="w-full" placeholder="Subjudul pendukung..." />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <Textarea v-model="form.deskripsi" class="w-full" rows="2" placeholder="Deskripsi singkat..." />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Link (opsional)</label>
                    <InputText v-model="form.link" class="w-full" placeholder="https://..." />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Teks Tombol</label>
                    <InputText v-model="form.tombol_teks" class="w-full" placeholder="Selengkapnya" />
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Gambar Desktop *</label>
                <div v-if="imgPreview" class="mb-2">
                    <Image :src="imgPreview" alt="preview" width="240" preview />
                </div>
                <FileUpload mode="basic" accept="image/*" :maxFileSize="5242880" @select="onImgSelect"
                    chooseLabel="Pilih Gambar" />
                <small class="text-muted-color block mt-1">Ukuran ideal: 1920x600px. Maks 5MB.</small>
                <small v-if="form.errors.gambar" class="text-red-500 block mt-1">{{ form.errors.gambar }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Gambar Mobile (opsional)</label>
                <div v-if="mobileImgPreview" class="mb-2">
                    <Image :src="mobileImgPreview" alt="preview mobile" width="120" preview />
                </div>
                <FileUpload mode="basic" accept="image/*" :maxFileSize="5242880" @select="onMobileImgSelect"
                    chooseLabel="Pilih Gambar Mobile" />
                <small class="text-muted-color block mt-1">Jika tidak diisi, akan menggunakan gambar desktop.</small>
                <small v-if="form.errors.gambar_mobile" class="text-red-500 block mt-1">{{ form.errors.gambar_mobile }}</small>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Urutan</label>
                    <InputNumber v-model="form.urutan" class="w-full" :min="0" />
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
