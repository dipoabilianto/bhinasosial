<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    department: Object,
});

const isEdit = !!props.department?.id;

const form = useForm({
    kode: props.department?.kode || '',
    nama: props.department?.nama || '',
    deskripsi: props.department?.deskripsi || '',
});

const submit = () => {
    if (isEdit) {
        form.put(`/departments/${props.department.id}`);
    } else {
        form.post('/departments');
    }
};
</script>

<template>
    <div class="max-w-lg">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/departments')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Jurusan</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Kode *</label>
                <InputText v-model="form.kode" class="w-full" placeholder="AKL, OTKP, BDP" />
                <small v-if="form.errors.kode" class="text-red-500">{{ form.errors.kode }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nama Jurusan *</label>
                <InputText v-model="form.nama" class="w-full" />
                <small v-if="form.errors.nama" class="text-red-500">{{ form.errors.nama }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <Textarea v-model="form.deskripsi" class="w-full" rows="3" />
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
