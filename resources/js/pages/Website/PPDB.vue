<script setup>
import { useForm, router } from '@inertiajs/vue3';
import WebsiteLayout from '@/layouts/WebsiteLayout.vue';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Select from 'primevue/select';
import Textarea from 'primevue/textarea';
import Button from 'primevue/button';
import FileUpload from 'primevue/fileupload';
import { ref, computed } from 'vue';

defineOptions({ layout: WebsiteLayout });

const props = defineProps({
    waves: Array,
});

const step = ref(1);
const fotoPreview = ref(null);

const waveOptions = computed(() =>
    props.waves.map(w => ({
        label: `${w.nama} (${w.jalur}) - ${w.tanggal_mulai} s.d ${w.tanggal_selesai}`,
        value: w.id,
    }))
);

const form = useForm({
    wave_id: null,
    nama_lengkap: '',
    panggilan: '',
    tempat_lahir: '',
    tanggal_lahir: null,
    jenis_kelamin: null,
    agama: null,
    nik: '',
    nisn: '',
    anak_ke: null,
    jumlah_saudara: null,
    alamat: '',
    rt_rw: '',
    kelurahan: '',
    kecamatan: '',
    kota: '',
    provinsi: null,
    kode_pos: '',
    telepon: '',
    email: '',
    foto: null,
    asal_sekolah: '',
    tahun_lulus: null,
    nama_ayah: '',
    nama_ibu: '',
    nama_wali: '',
    telepon_ortu: '',
    pekerjaan_ayah: '',
    pekerjaan_ibu: '',
    penghasilan_ortu: null,
});

const jkOptions = [
    { label: 'Laki-laki', value: 'L' },
    { label: 'Perempuan', value: 'P' },
];

const agamaOptions = [
    { label: 'Islam', value: 'Islam' },
    { label: 'Kristen', value: 'Kristen' },
    { label: 'Katolik', value: 'Katolik' },
    { label: 'Hindu', value: 'Hindu' },
    { label: 'Buddha', value: 'Buddha' },
    { label: 'Konghucu', value: 'Konghucu' },
];

const penghasilanOptions = [
    { label: '< 1 Juta', value: '<1jt' },
    { label: '1-3 Juta', value: '1-3jt' },
    { label: '3-5 Juta', value: '3-5jt' },
    { label: '5-10 Juta', value: '5-10jt' },
    { label: '> 10 Juta', value: '>10jt' },
];

const provinsiOptions = [
    { label: 'Jawa Barat', value: 'Jawa Barat' },
    { label: 'Jawa Tengah', value: 'Jawa Tengah' },
    { label: 'Jawa Timur', value: 'Jawa Timur' },
    { label: 'DKI Jakarta', value: 'DKI Jakarta' },
    { label: 'Banten', value: 'Banten' },
    { label: 'DI Yogyakarta', value: 'DI Yogyakarta' },
];

const onFotoSelect = (e) => {
    const file = e.files?.[0];
    if (file) {
        form.foto = file;
        fotoPreview.value = URL.createObjectURL(file);
    }
};

const nextStep = () => { if (step.value < 4) step.value++; };
const prevStep = () => { if (step.value > 1) step.value--; };

const submit = () => {
    const fd = new FormData();
    Object.entries(form).forEach(([k, v]) => {
        if (v !== null && v !== undefined) fd.append(k, v);
    });
    fd.append('provinsi', form.provinsi || '');

    router.post('/ppdb/daftar', fd, {
        headers: { 'Content-Type': 'multipart/form-data' },
        preserveScroll: true,
    });
};
</script>

<template>
    <div class="max-w-3xl mx-auto px-4 py-10">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold">PPDB Online</h1>
            <p class="text-text-secondary mt-2">Pendaftaran Peserta Didik Baru</p>
        </div>

        <div v-if="!waves?.length" class="text-center py-20">
            <i class="pi pi-calendar-times text-4xl text-muted-color mb-3"></i>
            <p class="text-text-secondary">Belum ada gelombang pendaftaran yang dibuka.</p>
        </div>

        <form v-else @submit.prevent="submit" class="bg-surface-card rounded-xl border border-border p-6 space-y-6">
            <!-- Progress -->
            <div class="flex gap-2 mb-6">
                <div v-for="s in 4" :key="s" class="flex-1 h-2 rounded-full transition-colors"
                    :class="step >= s ? 'bg-primary' : 'bg-surface-ground'" />
            </div>

            <!-- Step 1: Data Pribadi -->
            <div v-if="step === 1" class="space-y-4">
                <h2 class="text-lg font-semibold">Data Pribadi</h2>
                <div>
                    <label class="block text-sm font-medium mb-1">Pilih Gelombang *</label>
                    <Select v-model="form.wave_id" :options="waveOptions" class="w-full" placeholder="Pilih gelombang" />
                    <small v-if="form.errors.wave_id" class="text-red-500">{{ form.errors.wave_id }}</small>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium mb-1">Nama Lengkap *</label>
                        <InputText v-model="form.nama_lengkap" class="w-full" placeholder="Nama sesuai ijazah" />
                        <small v-if="form.errors.nama_lengkap" class="text-red-500">{{ form.errors.nama_lengkap }}</small>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Panggilan</label>
                        <InputText v-model="form.panggilan" class="w-full" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">NIK</label>
                        <InputText v-model="form.nik" class="w-full" />
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Tempat Lahir</label>
                        <InputText v-model="form.tempat_lahir" class="w-full" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Tanggal Lahir</label>
                        <InputText v-model="form.tanggal_lahir" type="date" class="w-full" />
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Jenis Kelamin</label>
                        <Select v-model="form.jenis_kelamin" :options="jkOptions" option-value="value" option-label="label" class="w-full" placeholder="Pilih" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Agama</label>
                        <Select v-model="form.agama" :options="agamaOptions" class="w-full" placeholder="Pilih" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">NISN</label>
                        <InputText v-model="form.nisn" class="w-full" />
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Anak Ke-</label>
                        <InputNumber v-model="form.anak_ke" class="w-full" :min="1" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Jumlah Saudara</label>
                        <InputNumber v-model="form.jumlah_saudara" class="w-full" :min="0" />
                    </div>
                </div>
            </div>

            <!-- Step 2: Alamat & Kontak -->
            <div v-if="step === 2" class="space-y-4">
                <h2 class="text-lg font-semibold">Alamat & Kontak</h2>
                <div>
                    <label class="block text-sm font-medium mb-1">Alamat</label>
                    <Textarea v-model="form.alamat" class="w-full" rows="2" />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">RT/RW</label>
                        <InputText v-model="form.rt_rw" class="w-full" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kelurahan</label>
                        <InputText v-model="form.kelurahan" class="w-full" />
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Kecamatan</label>
                        <InputText v-model="form.kecamatan" class="w-full" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kota</label>
                        <InputText v-model="form.kota" class="w-full" />
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Provinsi</label>
                        <Select v-model="form.provinsi" :options="provinsiOptions" class="w-full" placeholder="Pilih" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kode Pos</label>
                        <InputText v-model="form.kode_pos" class="w-full" />
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Telepon/HP</label>
                        <InputText v-model="form.telepon" class="w-full" placeholder="08xxx" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <InputText v-model="form.email" class="w-full" type="email" />
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Foto</label>
                    <FileUpload mode="basic" accept="image/*" :maxFileSize="2097152" @select="onFotoSelect" chooseLabel="Upload Foto" />
                    <small class="text-muted-color block mt-1">Format JPG/PNG, maks 2MB</small>
                </div>
            </div>

            <!-- Step 3: Asal Sekolah & Orang Tua -->
            <div v-if="step === 3" class="space-y-4">
                <h2 class="text-lg font-semibold">Asal Sekolah</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Asal Sekolah</label>
                        <InputText v-model="form.asal_sekolah" class="w-full" placeholder="Nama sekolah sebelumnya" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Tahun Lulus</label>
                        <InputNumber v-model="form.tahun_lulus" class="w-full" :min="2000" :max="2099" />
                    </div>
                </div>

                <h2 class="text-lg font-semibold mt-6">Data Orang Tua</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama Ayah</label>
                        <InputText v-model="form.nama_ayah" class="w-full" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama Ibu</label>
                        <InputText v-model="form.nama_ibu" class="w-full" />
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Wali (jika ada)</label>
                    <InputText v-model="form.nama_wali" class="w-full" />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Telepon Orang Tua</label>
                        <InputText v-model="form.telepon_ortu" class="w-full" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Penghasilan</label>
                        <Select v-model="form.penghasilan_ortu" :options="penghasilanOptions" option-value="value" option-label="label" class="w-full" placeholder="Pilih" show-clear />
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Pekerjaan Ayah</label>
                        <InputText v-model="form.pekerjaan_ayah" class="w-full" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Pekerjaan Ibu</label>
                        <InputText v-model="form.pekerjaan_ibu" class="w-full" />
                    </div>
                </div>
            </div>

            <!-- Step 4: Review -->
            <div v-if="step === 4" class="space-y-4">
                <h2 class="text-lg font-semibold">Review Data</h2>
                <p class="text-sm text-text-secondary">Periksa kembali data Anda sebelum mengirim.</p>
                <div class="bg-surface-ground rounded-lg p-4 text-sm space-y-2">
                    <p><strong>Nama:</strong> {{ form.nama_lengkap }}</p>
                    <p><strong>Tempat, Tgl Lahir:</strong> {{ form.tempat_lahir }}, {{ form.tanggal_lahir }}</p>
                    <p><strong>Jenis Kelamin:</strong> {{ form.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                    <p><strong>Asal Sekolah:</strong> {{ form.asal_sekolah || '-' }}</p>
                    <p><strong>Telepon:</strong> {{ form.telepon || '-' }}</p>
                    <p><strong>Email:</strong> {{ form.email || '-' }}</p>
                </div>
            </div>

            <!-- Navigation -->
            <div class="flex justify-between pt-4 border-t border-border">
                <Button v-if="step > 1" label="Sebelumnya" icon="pi pi-chevron-left" severity="secondary" @click="prevStep" />
                <div v-else />
                <Button v-if="step < 4" label="Selanjutnya" icon="pi pi-chevron-right" icon-pos="right" @click="nextStep" />
                <Button v-else label="Daftar Sekarang" icon="pi pi-check" type="submit" :loading="form.processing" />
            </div>
        </form>
    </div>
</template>
