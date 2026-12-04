<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    grade_level: Object,
});

const isEdit = !!props.grade_level?.id;

const form = useForm({
    tingkat: props.grade_level?.tingkat || null,
    nama: props.grade_level?.nama || '',
});

const submit = () => {
    if (isEdit) {
        form.put(`/grade-levels/${props.grade_level.id}`);
    } else {
        form.post('/grade-levels');
    }
};
</script>

<template>
    <div class="max-w-lg">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/grade-levels')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Tingkat Kelas</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Tingkat *</label>
                <InputNumber v-model="form.tingkat" class="w-full" :min="1" :max="15" />
                <small v-if="form.errors.tingkat" class="text-red-500">{{ form.errors.tingkat }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nama *</label>
                <InputText v-model="form.nama" class="w-full" placeholder="Kelas 10, Kelas 11, ..." />
                <small v-if="form.errors.nama" class="text-red-500">{{ form.errors.nama }}</small>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>
    </div>
</template>
