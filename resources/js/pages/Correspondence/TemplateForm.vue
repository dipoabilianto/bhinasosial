<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import Select from 'primevue/select';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    template: Object,
});

const isEdit = !!props.template?.id;

const form = useForm({
    nama: props.template?.nama || '',
    konten: props.template?.konten || '',
    variabel: props.template?.variabel || [],
    status: props.template?.status || 'aktif',
});

const statusOptions = [
    { label: 'Aktif', value: 'aktif' },
    { label: 'Nonaktif', value: 'nonaktif' },
];

const submit = () => {
    if (isEdit) {
        form.put(`/correspondence/templates/${props.template.id}`);
    } else {
        form.post('/correspondence/templates');
    }
};
</script>

<template>
    <div class="max-w-2xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/correspondence/templates')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Template</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Nama Template *</label>
                <InputText v-model="form.nama" class="w-full" placeholder="Nama template" />
                <small v-if="form.errors.nama" class="text-red-500">{{ form.errors.nama }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Konten *</label>
                <Textarea v-model="form.konten" class="w-full" rows="8" placeholder="Isi template surat..." />
                <small v-if="form.errors.konten" class="text-red-500">{{ form.errors.konten }}</small>
                <small v-else class="text-muted-color">Gunakan {{ variabel }} untuk data dinamis</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <Select v-model="form.status" :options="statusOptions" option-value="value" option-label="label" class="w-full" />
                <small v-if="form.errors.status" class="text-red-500">{{ form.errors.status }}</small>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
