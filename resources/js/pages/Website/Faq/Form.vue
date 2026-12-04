<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Textarea from 'primevue/textarea';
import Select from 'primevue/select';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    faq: Object,
});

const isEdit = !!props.faq?.id;

const form = useForm({
    pertanyaan: props.faq?.pertanyaan || '',
    jawaban: props.faq?.jawaban || '',
    kategori: props.faq?.kategori || null,
    urutan: props.faq?.urutan ?? 0,
    status: props.faq?.status || 'published',
});

const statusOptions = [
    { label: 'Draft', value: 'draft' },
    { label: 'Terbitkan', value: 'published' },
];

const kategoriOptions = [
    { label: 'Umum', value: 'umum' },
    { label: 'Pendaftaran', value: 'pendaftaran' },
    { label: 'Akademik', value: 'akademik' },
    { label: 'Teknis', value: 'teknis' },
];

const submit = () => {
    if (isEdit) {
        form.put(`/website/faqs/${props.faq.id}`);
    } else {
        form.post('/website/faqs');
    }
};
</script>

<template>
    <div class="max-w-2xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/website/faqs')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} FAQ</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Pertanyaan *</label>
                <InputText v-model="form.pertanyaan" class="w-full" placeholder="Pertanyaan..." />
                <small v-if="form.errors.pertanyaan" class="text-red-500">{{ form.errors.pertanyaan }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Jawaban *</label>
                <Textarea v-model="form.jawaban" class="w-full" rows="4" placeholder="Jawaban..." />
                <small v-if="form.errors.jawaban" class="text-red-500">{{ form.errors.jawaban }}</small>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Kategori</label>
                    <Select v-model="form.kategori" :options="kategoriOptions" option-value="value" option-label="label" class="w-full" placeholder="Pilih" show-clear />
                </div>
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
