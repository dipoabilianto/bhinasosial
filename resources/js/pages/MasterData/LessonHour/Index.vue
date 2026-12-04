<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import ToggleSwitch from 'primevue/toggleswitch';
import Tag from 'primevue/tag';
import DatePicker from 'primevue/datepicker';
import { useConfirm } from 'primevue/useconfirm';
import { ref, watch, reactive } from 'vue';
import { useToast } from '@/composables/useToast';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    lesson_hours: Object,
    next_jam_ke: Number,
    school_days: Array,
    last_waktu_selesai: String,
});

const confirm = useConfirm();
const search = ref('');

const { showError } = useToast();

const jamKeCounter = ref(props.next_jam_ke);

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
    jam_ke: jamKeCounter.value,
    waktu_mulai: props.last_waktu_selesai || '',
    waktu_selesai: '',
    durasi_menit: 40,
    is_break: false,
});

const shake = reactive({});

watch(() => form.errors, (errors) => {
    const values = Object.values(errors).filter(Boolean);
    if (values.length) showError(values[0]);
    for (const key of Object.keys(errors)) {
        if (errors[key]) shake[key] = true;
    }
}, { deep: true });

const onAnimEnd = (field) => { shake[field] = false; };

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

const onSearch = () => {
    router.get('/lesson-hours', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus jam pelajaran ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/lesson-hours/${id}`),
    });
};

const toggleDay = (day) => {
    router.put(`/school-days/${day.id}`, {
        is_active: !day.is_active,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const submit = () => {
    const selesai = form.waktu_selesai;
    form.post('/lesson-hours', {
        preserveState: true,
        onSuccess: () => {
            jamKeCounter.value++;
            form.jam_ke = jamKeCounter.value;
            form.waktu_selesai = '';
            form.waktu_mulai = selesai || props.last_waktu_selesai || '';
            form.durasi_menit = 40;
            form.is_break = false;
            form.clearErrors();
        },
    });
};
</script>

<template>
    <div class="space-y-4">
        <h1 class="text-2xl font-bold">Jam Pelajaran</h1>

        <div class="bg-surface-card rounded-xl border border-border p-4">
            <label class="block text-sm font-medium mb-2">Hari Belajar</label>
            <div class="flex flex-wrap gap-2">
                <Button v-for="day in school_days" :key="day.id"
                    :label="day.hari"
                    :severity="day.is_active ? 'primary' : 'secondary'"
                    :outlined="!day.is_active"
                    size="small"
                    :icon="day.is_active ? 'pi pi-check' : undefined"
                    @click="toggleDay(day)" />
            </div>
        </div>

        <form @submit.prevent="submit" class="bg-surface-card rounded-xl border border-border p-4 flex items-end gap-4 flex-wrap">
            <div class="min-w-24">
                <label class="block text-sm font-medium mb-1">Jam Ke-</label>
                <InputNumber v-model="form.jam_ke" class="w-full" :min="1" :max="20" disabled
                    :invalid="!!form.errors.jam_ke" :class="{ 'animate-shake': shake.jam_ke }" @animationend="onAnimEnd('jam_ke')" />
            </div>
            <div class="min-w-36">
                <label class="block text-sm font-medium mb-1">Mulai</label>
                <DatePicker
                    :modelValue="parseTime(form.waktu_mulai)"
                    @update:modelValue="(val) => { form.waktu_mulai = formatTime(val) }"
                    timeOnly hourFormat="24" fluid
                    :invalid="!!form.errors.waktu_mulai"
                    :class="{ 'animate-shake': shake.waktu_mulai }"
                    @animationend="onAnimEnd('waktu_mulai')" />
            </div>
            <div v-if="!form.is_break" class="min-w-32">
                <label class="block text-sm font-medium mb-1">Durasi</label>
                <InputNumber v-model="form.durasi_menit" class="w-full" :min="1"
                    :invalid="!!form.errors.durasi_menit" :class="{ 'animate-shake': shake.durasi_menit }" @animationend="onAnimEnd('durasi_menit')" />
            </div>
            <div v-else class="min-w-36">
                <label class="block text-sm font-medium mb-1">Selesai</label>
                <DatePicker
                    :modelValue="parseTime(form.waktu_selesai)"
                    @update:modelValue="(val) => { form.waktu_selesai = formatTime(val) }"
                    timeOnly hourFormat="24" fluid
                    :invalid="!!form.errors.waktu_selesai"
                    :class="{ 'animate-shake': shake.waktu_selesai }"
                    @animationend="onAnimEnd('waktu_selesai')" />
            </div>
            <div class="flex items-center gap-2 mb-1 min-w-fit">
                <ToggleSwitch v-model="form.is_break" input-id="is_break" />
                <label for="is_break" class="text-sm font-medium whitespace-nowrap">Istirahat</label>
            </div>
            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>

        <div class="flex items-center gap-2">
            <InputText v-model="search" placeholder="Cari..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!lesson_hours?.data?.length">
            <DataTable :value="lesson_hours?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (lesson_hours?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column header="#" style="width: 50px">
                    <template #body="{ data }">
                        <i :class="data.is_break ? 'pi pi-stopwatch text-orange-500' : 'pi pi-book text-primary'"></i>
                    </template>
                </Column>
                <Column field="jam_ke" header="Jam Ke-" />
                <Column field="waktu_mulai" header="Mulai" />
                <Column field="waktu_selesai" header="Selesai" />
                <Column field="durasi_menit" header="Durasi">
                    <template #body="{ data }">
                        {{ data.durasi_menit }} menit
                    </template>
                </Column>
                <Column header="">
                    <template #body="{ data }">
                        <Tag v-if="data.is_break" value="Istirahat" severity="warn" rounded />
                    </template>
                </Column>
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <div class="flex gap-1">
                            <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                                @click="router.get(`/lesson-hours/${data.id}/edit`)" />
                            <Button icon="pi pi-trash" severity="danger" outlined size="small"
                                @click="destroy(data.id)" />
                        </div>
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="lesson_hours?.data?.length">
            <span v-if="lesson_hours?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(lesson_hours.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ lesson_hours?.current_page ?? 1 }} / {{ lesson_hours?.last_page ?? 1 }}</span>
            <span v-if="lesson_hours?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(lesson_hours.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
