<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import Textarea from 'primevue/textarea';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    student: Object,
});

const isEdit = !!props.student?.id;

const form = useForm({
    nis: props.student?.nis || '',
    nisn: props.student?.nisn || '',
    nik: props.student?.nik || '',
    nama_lengkap: props.student?.nama_lengkap || '',
    panggilan: props.student?.panggilan || '',
    tempat_lahir: props.student?.tempat_lahir || '',
    tanggal_lahir: props.student?.tanggal_lahir || '',
    jenis_kelamin: props.student?.jenis_kelamin || null,
    agama: props.student?.agama || '',
    alamat: props.student?.alamat || '',
    rt_rw: props.student?.rt_rw || '',
    dusun: props.student?.dusun || '',
    kelurahan: props.student?.kelurahan || '',
    kecamatan: props.student?.kecamatan || '',
    kode_pos: props.student?.kode_pos || '',
    telepon: props.student?.telepon || '',
    email: props.student?.email || props.student?.user?.email || '',
    nama_ayah: props.student?.nama_ayah || '',
    nama_ibu: props.student?.nama_ibu || '',
    pekerjaan_ayah: props.student?.pekerjaan_ayah || '',
    pekerjaan_ibu: props.student?.pekerjaan_ibu || '',
    status: props.student?.status || 'aktif',
    password: '',
});

const submit = () => {
    if (isEdit) {
        form.put(`/students/${props.student.id}`);
    } else {
        form.post('/students');
    }
};
</script>

<template>
    <div class="max-w-3xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/students')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Siswa</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-6 bg-surface-card rounded-xl border border-border p-6">
            <h2 class="font-semibold text-lg border-b border-border pb-2">Data Pribadi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">NIS *</label>
                    <InputText v-model="form.nis" class="w-full" />
                    <small v-if="form.errors.nis" class="text-red-500">{{ form.errors.nis }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">NISN</label>
                    <InputText v-model="form.nisn" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">NIK</label>
                    <InputText v-model="form.nik" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Lengkap *</label>
                    <InputText v-model="form.nama_lengkap" class="w-full" />
                    <small v-if="form.errors.nama_lengkap" class="text-red-500">{{ form.errors.nama_lengkap }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Panggilan</label>
                    <InputText v-model="form.panggilan" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jenis Kelamin</label>
                    <Select v-model="form.jenis_kelamin" :options="['L', 'P']" class="w-full" placeholder="Pilih" />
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
                    <label class="block text-sm font-medium mb-1">Agama</label>
                    <Select v-model="form.agama" :options="['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu']"
                        class="w-full" placeholder="Pilih" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <Select v-model="form.status" :options="['aktif', 'lulus', 'keluar', 'mutasi']" class="w-full" />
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

            <h2 class="font-semibold text-lg border-b border-border pb-2">Alamat</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Alamat</label>
                    <Textarea v-model="form.alamat" class="w-full" rows="2" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">RT/RW</label>
                    <InputText v-model="form.rt_rw" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Dusun</label>
                    <InputText v-model="form.dusun" class="w-full" />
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
                    <label class="block text-sm font-medium mb-1">Kode Pos</label>
                    <InputText v-model="form.kode_pos" class="w-full" />
                </div>
            </div>

            <h2 class="font-semibold text-lg border-b border-border pb-2">Data Orang Tua</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Ayah</label>
                    <InputText v-model="form.nama_ayah" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Pekerjaan Ayah</label>
                    <InputText v-model="form.pekerjaan_ayah" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Ibu</label>
                    <InputText v-model="form.nama_ibu" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Pekerjaan Ibu</label>
                    <InputText v-model="form.pekerjaan_ibu" class="w-full" />
                </div>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
