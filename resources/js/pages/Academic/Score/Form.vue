<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Select from 'primevue/select';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    score: Object,
});

const form = useForm({
    tipe: props.score?.tipe || '',
    nama_tugas: props.score?.nama_tugas || '',
    nilai: props.score?.nilai || null,
    bobot: props.score?.bobot || null,
    tanggal: props.score?.tanggal
        ? props.score.tanggal.substring(0, 10)
        : '',
});

const tipeOptions = [
    { label: 'Tugas', value: 'Tugas' },
    { label: 'UTS', value: 'UTS' },
    { label: 'UAS', value: 'UAS' },
    { label: 'Praktik', value: 'Praktik' },
];

const submit = () => {
    form.put(`/academic/scores/${props.score.id}`);
};
</script>

<template>
    <div class="max-w-lg">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/academic/scores')" />
            <h1 class="text-2xl font-bold mt-2">Edit Nilai</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Siswa</label>
                    <InputText :value="score?.student?.nama_lengkap" disabled class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Mata Pelajaran</label>
                    <InputText :value="score?.subject?.nama" disabled class="w-full" />
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Jenis</label>
                <Select v-model="form.tipe" :options="tipeOptions" optionLabel="label" optionValue="value"
                    class="w-full" placeholder="Pilih jenis" />
                <small v-if="form.errors.tipe" class="text-red-500">{{ form.errors.tipe }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nama Tugas</label>
                <InputText v-model="form.nama_tugas" class="w-full" placeholder="Nama tugas (opsional)" />
                <small v-if="form.errors.nama_tugas" class="text-red-500">{{ form.errors.nama_tugas }}</small>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nilai</label>
                    <InputNumber v-model="form.nilai" :min="0" :max="100" class="w-full" placeholder="0-100" />
                    <small v-if="form.errors.nilai" class="text-red-500">{{ form.errors.nilai }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Bobot</label>
                    <InputNumber v-model="form.bobot" :min="0" class="w-full" placeholder="Bobot (opsional)" />
                    <small v-if="form.errors.bobot" class="text-red-500">{{ form.errors.bobot }}</small>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tanggal</label>
                <InputText v-model="form.tanggal" type="date" class="w-full" />
                <small v-if="form.errors.tanggal" class="text-red-500">{{ form.errors.tanggal }}</small>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" class="w-full" />
        </form>
    </div>
</template>
