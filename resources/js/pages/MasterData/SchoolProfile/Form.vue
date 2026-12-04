<script setup>
import { useForm, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import Select from 'primevue/select';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    profile: Object,
});

const logoPreview = ref(null);
const faviconPreview = ref(null);

const existingLogoUrl = computed(() => {
    if (!props.profile?.logo) return null;
    if (props.profile.logo.startsWith('http')) return props.profile.logo;
    return `/storage/${props.profile.logo}`;
});

const existingFaviconUrl = computed(() => {
    if (!props.profile?.favicon) return null;
    if (props.profile.favicon.startsWith('http')) return props.profile.favicon;
    return `/storage/${props.profile.favicon}`;
});

const defaultConfig = {
    template: 'formal',
    show_logo: true,
    columns: ['no', 'tugas', 'uts', 'uas', 'praktik', 'na', 'predikat', 'tuntas'],
    show_kkm: true,
    show_average: true,
    show_rank: false,
    show_attendance_summary: true,
    footer_notes: '',
    signatures: [
        { label: 'Kepala Sekolah', field: 'kepala_sekolah' },
        { label: 'Wali Kelas', field: 'wali_kelas' },
        { label: 'Siswa', field: 'siswa' },
    ],
};

const form = useForm({
    nama_sekolah: props.profile?.nama_sekolah || '',
    npsn: props.profile?.npsn || '',
    nss: props.profile?.nss || '',
    akreditasi: props.profile?.akreditasi || null,
    alamat: props.profile?.alamat || '',
    kelurahan: props.profile?.kelurahan || '',
    kecamatan: props.profile?.kecamatan || '',
    kota: props.profile?.kota || '',
    provinsi: props.profile?.provinsi || '',
    kode_pos: props.profile?.kode_pos || '',
    email: props.profile?.email || '',
    website: props.profile?.website || '',
    telepon: props.profile?.telepon || '',
    kepala_sekolah: props.profile?.kepala_sekolah || '',
    yayasan: props.profile?.yayasan || '',
    sejarah: props.profile?.sejarah || '',
    sosial_media: props.profile?.sosial_media || [],
    google_maps: props.profile?.google_maps || '',
    visi: props.profile?.visi || '',
    misi: props.profile?.misi || '',
    status: props.profile?.status ?? true,
    logo: null,
    favicon: null,
    transcript_config: props.profile?.transcript_config || { ...defaultConfig },
});

const transcriptTemplates = [
    { label: 'Formal', value: 'formal' },
    { label: 'Compact', value: 'compact' },
    { label: 'Modern', value: 'modern' },
];

const availableColumns = [
    { label: 'Tugas', value: 'tugas' },
    { label: 'UTS', value: 'uts' },
    { label: 'UAS', value: 'uas' },
    { label: 'Praktik', value: 'praktik' },
    { label: 'Nilai Akhir (NA)', value: 'na' },
    { label: 'Predikat', value: 'predikat' },
    { label: 'Ket. Tuntas', value: 'tuntas' },
];

const handleLogoChange = (e) => {
    const file = e.target.files?.[0];
    if (file) {
        form.logo = file;
        logoPreview.value = URL.createObjectURL(file);
    }
};

const handleFaviconChange = (e) => {
    const file = e.target.files?.[0];
    if (file) {
        form.favicon = file;
        faviconPreview.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.post('/school-profile', {
        onSuccess: () => {
            logoPreview.value = null;
            faviconPreview.value = null;
        },
    });
};
</script>

<template>
    <div class="max-w-3xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/school-profile')" />
            <h1 class="text-2xl font-bold mt-2">{{ props.profile?.id ? 'Edit' : 'Tambah' }} Profil Sekolah</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-6 bg-surface-card rounded-xl border border-border p-6">
            <h2 class="font-semibold text-lg border-b border-border pb-2">Informasi Umum</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Nama Sekolah *</label>
                    <InputText v-model="form.nama_sekolah" class="w-full" />
                    <small v-if="form.errors.nama_sekolah" class="text-red-500">{{ form.errors.nama_sekolah }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">NPSN</label>
                    <InputText v-model="form.npsn" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">NSS</label>
                    <InputText v-model="form.nss" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Akreditasi</label>
                    <Select v-model="form.akreditasi" :options="['A', 'B', 'C', 'Tidak Terakreditasi']"
                        class="w-full" placeholder="Pilih" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Yayasan</label>
                    <InputText v-model="form.yayasan" class="w-full" />
                </div>
            </div>

            <h2 class="font-semibold text-lg border-b border-border pb-2">Logo & Favicon</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Logo Sekolah</label>
                    <div class="flex items-start gap-4">
                        <div class="w-24 h-24 rounded-xl border-2 border-dashed border-border overflow-hidden shrink-0 flex items-center justify-center bg-surface">
                            <img v-if="logoPreview || existingLogoUrl" :src="logoPreview || existingLogoUrl"
                                class="w-full h-full object-contain p-1">
                            <svg v-else class="h-8 w-8 text-muted-color" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <input type="file" accept="image/png,image/jpeg,image/svg+xml" @change="handleLogoChange"
                                class="block w-full text-sm text-color file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-all cursor-pointer">
                            <p class="text-xs text-muted-color mt-1.5">PNG, JPG, atau SVG. Maks 2MB</p>
                            <small v-if="form.errors.logo" class="text-red-500">{{ form.errors.logo }}</small>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Favicon</label>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl border-2 border-dashed border-border overflow-hidden shrink-0 flex items-center justify-center bg-surface">
                            <img v-if="faviconPreview || existingFaviconUrl" :src="faviconPreview || existingFaviconUrl"
                                class="w-full h-full object-contain p-0.5">
                            <svg v-else class="h-5 w-5 text-muted-color" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <input type="file" accept="image/png,image/x-icon,image/svg+xml" @change="handleFaviconChange"
                                class="block w-full text-sm text-color file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-all cursor-pointer">
                            <p class="text-xs text-muted-color mt-1.5">PNG, ICO, atau SVG. Maks 512KB</p>
                            <small v-if="form.errors.favicon" class="text-red-500">{{ form.errors.favicon }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="font-semibold text-lg border-b border-border pb-2">Kontak</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <InputText v-model="form.email" type="email" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Telepon</label>
                    <InputText v-model="form.telepon" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Website</label>
                    <InputText v-model="form.website" class="w-full" placeholder="https://" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Kepala Sekolah</label>
                    <InputText v-model="form.kepala_sekolah" class="w-full" />
                </div>
            </div>

            <h2 class="font-semibold text-lg border-b border-border pb-2">Alamat</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Alamat</label>
                    <Textarea v-model="form.alamat" class="w-full" rows="2" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Kelurahan</label>
                    <InputText v-model="form.kelurahan" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Kecamatan</label>
                    <InputText v-model="form.kecamatan" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Kota</label>
                    <InputText v-model="form.kota" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Provinsi</label>
                    <InputText v-model="form.provinsi" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Kode Pos</label>
                    <InputText v-model="form.kode_pos" class="w-full" />
                </div>
            </div>

            <h2 class="font-semibold text-lg border-b border-border pb-2">Profil & Sejarah</h2>
            <div>
                <label class="block text-sm font-medium mb-1">Visi</label>
                <Textarea v-model="form.visi" class="w-full" rows="3" />
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Misi</label>
                <Textarea v-model="form.misi" class="w-full" rows="4" />
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Sejarah</label>
                <Textarea v-model="form.sejarah" class="w-full" rows="4" />
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Google Maps Embed URL</label>
                <InputText v-model="form.google_maps" class="w-full" placeholder="https://maps.google.com/?q=..." />
            </div>

            <h2 class="font-semibold text-lg border-b border-border pb-2">Pengaturan Transkrip</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Template Transkrip</label>
                    <Select v-model="form.transcript_config.template" :options="transcriptTemplates" option-label="label" option-value="value" class="w-full" />
                </div>
                <div class="flex items-end pb-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" v-model="form.transcript_config.show_logo" class="rounded border-border" />
                        <span class="text-sm">Tampilkan logo di kop</span>
                    </label>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Kolom yang Ditampilkan</label>
                    <div class="flex flex-wrap gap-3">
                        <label v-for="col in availableColumns" :key="col.value" class="flex items-center gap-1.5 cursor-pointer">
                            <input type="checkbox" :value="col.value" v-model="form.transcript_config.columns" class="rounded border-border" />
                            <span class="text-sm">{{ col.label }}</span>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" v-model="form.transcript_config.show_kkm" class="rounded border-border" />
                        <span class="text-sm">Tampilkan KKM</span>
                    </label>
                </div>
                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" v-model="form.transcript_config.show_average" class="rounded border-border" />
                        <span class="text-sm">Tampilkan rata-rata</span>
                    </label>
                </div>
                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" v-model="form.transcript_config.show_rank" class="rounded border-border" />
                        <span class="text-sm">Tampilkan peringkat</span>
                    </label>
                </div>
                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" v-model="form.transcript_config.show_attendance_summary" class="rounded border-border" />
                        <span class="text-sm">Tampilkan ringkasan kehadiran</span>
                    </label>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Catatan Kaki Transkrip</label>
                    <Textarea v-model="form.transcript_config.footer_notes" class="w-full" rows="2" placeholder="Opsional: catatan tambahan di transkrip" />
                </div>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
