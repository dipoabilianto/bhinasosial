<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import Button from 'primevue/button';
import Tag from 'primevue/tag';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    transcript: Object,
    students: Array,
});

const isEdit = !!props.transcript?.id;

const form = useForm({
    student_id: props.transcript?.student_id || null,
});

const submit = () => {
    if (isEdit) {
        form.put(`/academic/transcripts/${props.transcript.id}`);
    } else {
        form.post('/academic/transcripts');
    }
};

const generatePdf = () => {
    router.post(`/academic/transcripts/${props.transcript.id}/generate-pdf`, {}, {
        preserveState: true,
    });
};

const downloadPdf = () => {
    window.open(`/academic/transcripts/${props.transcript.id}/download`, '_blank');
};

const studentLabel = (s) => `${s.nama_lengkap} (${s.nis})`;
</script>

<template>
    <div class="max-w-lg">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/academic/transcripts')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Transkrip</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Siswa *</label>
                <Select v-model="form.student_id" :options="students" option-label="nama_lengkap" option-value="id" class="w-full" placeholder="Pilih siswa" filter />
                <small v-if="form.errors.student_id" class="text-red-500">{{ form.errors.student_id }}</small>
            </div>

            <div v-if="isEdit">
                <label class="block text-sm font-medium mb-1">Nomor Transkrip</label>
                <InputText :model-value="transcript.nomor_transkrip" class="w-full" disabled />
            </div>

            <div v-if="isEdit" class="flex items-center gap-2">
                <label class="text-sm font-medium">Status PDF:</label>
                <Tag v-if="transcript.file_pdf" value="Tersedia" severity="success" />
                <Tag v-else value="Belum dibuat" severity="warn" />
            </div>

            <div v-if="isEdit" class="flex gap-2">
                <Button type="button" label="Generate PDF" icon="pi pi-file-pdf" severity="info" @click="generatePdf" />
                <Button v-if="transcript.file_pdf" type="button" label="Download" icon="pi pi-download" severity="success" @click="downloadPdf" outlined />
            </div>

            <div class="flex gap-2 pt-2">
                <Button type="submit" :label="isEdit ? 'Update' : 'Simpan'" icon="pi pi-check" :loading="form.processing" />
            </div>
        </form>
    </div>
</template>
