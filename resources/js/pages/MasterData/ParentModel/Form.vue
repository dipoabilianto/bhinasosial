<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    parent: Object,
});

const isEdit = !!props.parent?.id;

const form = useForm({
    nik_ayah: props.parent?.nik_ayah || '',
    nama_ayah: props.parent?.nama_ayah || '',
    pekerjaan_ayah: props.parent?.pekerjaan_ayah || '',
    nik_ibu: props.parent?.nik_ibu || '',
    nama_ibu: props.parent?.nama_ibu || '',
    pekerjaan_ibu: props.parent?.pekerjaan_ibu || '',
    alamat: props.parent?.alamat || '',
    telepon: props.parent?.telepon || '',
    email: props.parent?.email || '',
});

const submit = () => {
    if (isEdit) {
        form.put(`/parents/${props.parent.id}`);
    } else {
        form.post('/parents');
    }
};
</script>

<template>
    <div class="max-w-lg">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/parents')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Orang Tua / Wali</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <h3 class="font-semibold text-lg border-b border-border pb-2">Data Ayah</h3>

            <div>
                <label class="block text-sm font-medium mb-1">NIK Ayah</label>
                <InputText v-model="form.nik_ayah" class="w-full" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nama Ayah *</label>
                <InputText v-model="form.nama_ayah" class="w-full" />
                <small v-if="form.errors.nama_ayah" class="text-red-500">{{ form.errors.nama_ayah }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Pekerjaan Ayah</label>
                <InputText v-model="form.pekerjaan_ayah" class="w-full" />
            </div>

            <h3 class="font-semibold text-lg border-b border-border pb-2 mt-6">Data Ibu</h3>

            <div>
                <label class="block text-sm font-medium mb-1">NIK Ibu</label>
                <InputText v-model="form.nik_ibu" class="w-full" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nama Ibu *</label>
                <InputText v-model="form.nama_ibu" class="w-full" />
                <small v-if="form.errors.nama_ibu" class="text-red-500">{{ form.errors.nama_ibu }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Pekerjaan Ibu</label>
                <InputText v-model="form.pekerjaan_ibu" class="w-full" />
            </div>

            <h3 class="font-semibold text-lg border-b border-border pb-2 mt-6">Kontak</h3>

            <div>
                <label class="block text-sm font-medium mb-1">Alamat</label>
                <Textarea v-model="form.alamat" class="w-full" rows="3" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Telepon</label>
                <InputText v-model="form.telepon" class="w-full" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <InputText v-model="form.email" class="w-full" type="email" />
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
