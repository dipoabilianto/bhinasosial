<script setup>
import { useForm, router } from '@inertiajs/vue3';
import { watch } from 'vue';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Select from 'primevue/select';
import Textarea from 'primevue/textarea';
import Button from 'primevue/button';
import ToggleSwitch from 'primevue/toggleswitch';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    jabatan: Object,
});

const isEdit = !!props.jabatan?.id;

const form = useForm({
    kode: props.jabatan?.kode || '',
    nama: props.jabatan?.nama || '',
    level: props.jabatan?.level || null,
    kategori: props.jabatan?.kategori || null,
    deskripsi: props.jabatan?.deskripsi || '',
    urutan: props.jabatan?.urutan ?? 0,
    status: props.jabatan?.status ?? true,
});

function generateKode(nama) {
    if (!nama) return '';
    const words = nama.trim().split(/\s+/);
    if (words.length === 1) {
        return words[0].toUpperCase().substring(0, 6);
    }
    return words[0].toUpperCase().substring(0, 3)
        + words[1].toUpperCase().substring(0, 3);
}

watch(() => form.nama, (val) => {
    if (isEdit) return;
    form.kode = generateKode(val);
});

const levelOptions = [
    { label: 'Sekolah', value: 'sekolah' },
    { label: 'Jurusan', value: 'jurusan' },
    { label: 'Ekskul', value: 'ekskul' },
];

const kategoriOptions = [
    { label: 'Struktural', value: 'struktural' },
    { label: 'Wali Kelas', value: 'wali_kelas' },
    { label: 'Pembina', value: 'pembina' },
    { label: 'Lainnya', value: 'lainnya' },
];

const submit = () => {
    if (isEdit) {
        form.put(`/ref-jabatan/${props.jabatan.id}`);
    } else {
        form.post('/ref-jabatan');
    }
};
</script>

<template>
    <div class="max-w-lg">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/ref-jabatan')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Jabatan</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Kode *</label>
                <InputText :modelValue="form.kode" disabled class="w-full bg-surface-muted" />
                <small class="text-text-secondary">Otomatis dari nama jabatan</small>
                <small v-if="form.errors.kode" class="text-red-500">{{ form.errors.kode }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nama Jabatan *</label>
                <InputText v-model="form.nama" class="w-full" placeholder="Kepala Sekolah" />
                <small v-if="form.errors.nama" class="text-red-500">{{ form.errors.nama }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Level</label>
                <Select v-model="form.level" :options="levelOptions" optionLabel="label" optionValue="value"
                    class="w-full" placeholder="Pilih level" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Kategori</label>
                <Select v-model="form.kategori" :options="kategoriOptions" optionLabel="label" optionValue="value"
                    class="w-full" placeholder="Pilih kategori" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <Textarea v-model="form.deskripsi" class="w-full" rows="2" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Urutan</label>
                <InputNumber v-model="form.urutan" class="w-full" :min="0" />
            </div>

            <div class="flex items-center gap-2">
                <ToggleSwitch v-model="form.status" />
                <label class="text-sm font-medium">Aktif</label>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
