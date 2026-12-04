<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputNumber from 'primevue/inputnumber';
import ToggleSwitch from 'primevue/toggleswitch';
import Button from 'primevue/button';
import DatePicker from 'primevue/datepicker';
import { watch } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    lesson_hour: Object,
});

const isEdit = !!props.lesson_hour?.id;

function addMinutes(time, minutes) {
    if (!time) return '';
    const [h, m] = time.split(':').map(Number);
    const total = (h * 60 + m + minutes) % 1440;
    const jam = Math.floor(total / 60);
    const menit = total % 60;
    return `${String(jam).padStart(2, '0')}:${String(menit).padStart(2, '0')}`;
}

function diffMinutes(start, end) {
    if (!start || !end) return 0;
    const [h1, m1] = start.split(':').map(Number);
    const [h2, m2] = end.split(':').map(Number);
    return (h2 * 60 + m2) - (h1 * 60 + m1);
}

function parseTime(str) {
    if (!str) return null;
    const parts = str.split(':');
    const h = parseInt(parts[0], 10);
    const m = parseInt(parts[1], 10);
    if (isNaN(h) || isNaN(m)) return null;
    const d = new Date();
    d.setHours(h, m, 0, 0);
    return d;
}

function formatTime(date) {
    if (!date || !(date instanceof Date) || isNaN(date.getTime())) return '';
    return `${String(date.getHours()).padStart(2, '0')}:${String(date.getMinutes()).padStart(2, '0')}`;
}

const form = useForm({
    jam_ke: props.lesson_hour?.jam_ke || null,
    waktu_mulai: props.lesson_hour?.waktu_mulai || '',
    waktu_selesai: props.lesson_hour?.waktu_selesai || '',
    durasi_menit: props.lesson_hour?.durasi_menit || 40,
    is_break: props.lesson_hour?.is_break || false,
});

watch([() => form.waktu_mulai, () => form.durasi_menit], () => {
    if (!form.is_break && form.waktu_mulai && form.durasi_menit) {
        form.waktu_selesai = addMinutes(form.waktu_mulai, form.durasi_menit);
    }
}, { immediate: true });

watch([() => form.waktu_mulai, () => form.waktu_selesai], () => {
    if (form.is_break && form.waktu_mulai && form.waktu_selesai) {
        const diff = diffMinutes(form.waktu_mulai, form.waktu_selesai);
        if (diff > 0) form.durasi_menit = diff;
    }
});

watch(() => form.is_break, (val) => {
    if (val) {
        if (form.waktu_mulai && form.waktu_selesai) {
            const diff = diffMinutes(form.waktu_mulai, form.waktu_selesai);
            if (diff > 0) form.durasi_menit = diff;
        }
    } else {
        if (form.waktu_mulai && form.durasi_menit) {
            form.waktu_selesai = addMinutes(form.waktu_mulai, form.durasi_menit);
        }
    }
});

const submit = () => {
    if (isEdit) {
        form.put(`/lesson-hours/${props.lesson_hour.id}`);
    } else {
        form.post('/lesson-hours');
    }
};
</script>

<template>
    <div class="max-w-lg">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/lesson-hours')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Jam Pelajaran</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Jam Ke- *</label>
                <InputNumber v-model="form.jam_ke" class="w-full" :min="1" :max="20" />
                <small v-if="form.errors.jam_ke" class="text-red-500">{{ form.errors.jam_ke }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Waktu Mulai *</label>
                <DatePicker
                    :modelValue="parseTime(form.waktu_mulai)"
                    @update:modelValue="(val) => { form.waktu_mulai = formatTime(val) }"
                    timeOnly hourFormat="24" fluid />
                <small v-if="form.errors.waktu_mulai" class="text-red-500">{{ form.errors.waktu_mulai }}</small>
            </div>

            <div v-if="!form.is_break">
                <label class="block text-sm font-medium mb-1">Durasi (Menit) *</label>
                <InputNumber v-model="form.durasi_menit" fluid :min="1" />
                <small v-if="form.errors.durasi_menit" class="text-red-500">{{ form.errors.durasi_menit }}</small>
            </div>
            <div v-else>
                <label class="block text-sm font-medium mb-1">Waktu Selesai *</label>
                <DatePicker
                    :modelValue="parseTime(form.waktu_selesai)"
                    @update:modelValue="(val) => { form.waktu_selesai = formatTime(val) }"
                    timeOnly hourFormat="24" fluid />
                <small v-if="form.errors.waktu_selesai" class="text-red-500">{{ form.errors.waktu_selesai }}</small>
            </div>

            <div class="flex items-center gap-2">
                <ToggleSwitch v-model="form.is_break" input-id="is_break" />
                <label for="is_break" class="text-sm font-medium">Istirahat</label>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" class="w-full" />
        </form>
    </div>
</template>
