<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import MultiSelect from 'primevue/multiselect';
import Textarea from 'primevue/textarea';
import Button from 'primevue/button';
import { ref } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    teacher: Object,
    ref_jabatan: Array,
    subjects: Array,
});

const isEdit = !!props.teacher?.id;

const form = useForm({
    nik: props.teacher?.nik || '',
    nip: props.teacher?.nip || '',
    nuptk: props.teacher?.nuptk || '',
    nama_lengkap: props.teacher?.nama_lengkap || '',
    gelar_depan: props.teacher?.gelar_depan || '',
    gelar_belakang: props.teacher?.gelar_belakang || '',
    tempat_lahir: props.teacher?.tempat_lahir || '',
    tanggal_lahir: props.teacher?.tanggal_lahir || '',
    jenis_kelamin: props.teacher?.jenis_kelamin || null,
    agama: props.teacher?.agama || '',
    alamat: props.teacher?.alamat || '',
    telepon: props.teacher?.telepon || '',
    email: props.teacher?.email || props.teacher?.user?.email || '',
    password: '',
    status_kepegawaian: props.teacher?.status_kepegawaian || null,
    jenis_ptk: props.teacher?.jenis_ptk || '',
    jenjang_pendidikan: props.teacher?.jenjang_pendidikan || null,
    jurusan_pendidikan: props.teacher?.jurusan_pendidikan || '',
    sertifikasi: props.teacher?.sertifikasi || '',
    tmt_kerja: props.teacher?.tmt_kerja || '',
    jabatan_ids: props.teacher?.jabatans?.map(j => j.id) || [],
    subject_ids: props.teacher?.subjects?.map(s => s.id) || [],
});

const submit = () => {
    if (isEdit) {
        form.put(`/teachers/${props.teacher.id}`);
    } else {
        form.post('/teachers');
    }
};

const statusKepegawaianOptions = [
    { label: 'PNS', value: 'PNS' },
    { label: 'PPPK', value: 'PPPK' },
    { label: 'GTY', value: 'GTY' },
    { label: 'Honorer Sekolah', value: 'Honorer Sekolah' },
    { label: 'Honorer Yayasan', value: 'Honorer Yayasan' },
];

const jenjangPendidikanOptions = [
    { label: 'SMA/Sederajat', value: 'SMA' },
    { label: 'D1', value: 'D1' },
    { label: 'D2', value: 'D2' },
    { label: 'D3', value: 'D3' },
    { label: 'D4', value: 'D4' },
    { label: 'S1', value: 'S1' },
    { label: 'S2', value: 'S2' },
    { label: 'S3', value: 'S3' },
];
</script>

<template>
    <div class="max-w-3xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/teachers')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Guru</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <h2 class="text-lg font-semibold border-b border-border pb-2">Data Pribadi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Lengkap *</label>
                    <InputText v-model="form.nama_lengkap" class="w-full" />
                    <small v-if="form.errors.nama_lengkap" class="text-red-500">{{ form.errors.nama_lengkap }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">NIK</label>
                    <InputText v-model="form.nik" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">NIP</label>
                    <InputText v-model="form.nip" class="w-full" placeholder="196501011990031012" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">NUPTK</label>
                    <InputText v-model="form.nuptk" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jenis Kelamin</label>
                    <Select v-model="form.jenis_kelamin" :options="['L', 'P']" class="w-full"
                        placeholder="Pilih" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Agama</label>
                    <InputText v-model="form.agama" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tempat Lahir</label>
                    <InputText v-model="form.tempat_lahir" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Lahir</label>
                    <InputText v-model="form.tanggal_lahir" type="date" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <InputText v-model="form.email" type="email" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Telepon</label>
                    <InputText v-model="form.telepon" class="w-full" />
                </div>
                <div v-if="!isEdit" class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Password</label>
                    <InputText v-model="form.password" type="password" class="w-full" placeholder="Kosongkan untuk random" />
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Alamat</label>
                <Textarea v-model="form.alamat" class="w-full" rows="3" />
            </div>

            <h2 class="text-lg font-semibold border-b border-border pb-2 mt-6">Data Kepegawaian</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Status Kepegawaian</label>
                    <Select v-model="form.status_kepegawaian" :options="statusKepegawaianOptions" optionLabel="label" optionValue="value" class="w-full" placeholder="Pilih" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Mata Pelajaran Yang Diampu</label>
                    <MultiSelect v-model="form.subject_ids" :options="subjects || []" optionLabel="nama" optionValue="id"
                        class="w-full" placeholder="Pilih mata pelajaran" filter />
                    <small v-if="form.errors.subject_ids" class="text-red-500">{{ form.errors.subject_ids }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jenjang Pendidikan</label>
                    <Select v-model="form.jenjang_pendidikan" :options="jenjangPendidikanOptions" optionLabel="label" optionValue="value" class="w-full" placeholder="Pilih" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jurusan / Prodi</label>
                    <InputText v-model="form.jurusan_pendidikan" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Sertifikasi</label>
                    <InputText v-model="form.sertifikasi" class="w-full" placeholder="Sudah/Belum" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">TMT Kerja</label>
                    <InputText v-model="form.tmt_kerja" type="date" class="w-full" />
                </div>
            </div>

            <h2 class="text-lg font-semibold border-b border-border pb-2 mt-6">Tugas Tambahan</h2>
            <div>
                <label class="block text-sm font-medium mb-1">Jabatan / Tugas Tambahan</label>
                <MultiSelect v-model="form.jabatan_ids" :options="ref_jabatan || []" optionLabel="nama" optionValue="id" class="w-full" placeholder="Pilih jabatan" filter />
                <small v-if="form.errors.jabatan_ids" class="text-red-500">{{ form.errors.jabatan_ids }}</small>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" class="mt-4" />
        </form>
    </div>
</template>
