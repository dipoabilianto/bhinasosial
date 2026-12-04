<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Select from 'primevue/select';
import ToggleSwitch from 'primevue/toggleswitch';
import Tag from 'primevue/tag';
import { useConfirm } from 'primevue/useconfirm';
import { ref, watch, reactive } from 'vue';
import { useToast } from '@/composables/useToast';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    subjects: Object,
    departments: Array,
});

const confirm = useConfirm();
const search = ref('');

const { showError } = useToast();

const form = useForm({
    kode: '',
    nama: '',
    department_id: null,
    jenis: null,
    jam_per_minggu: 0,
    is_praktik: false,
});

const jenisOptions = [
    { label: 'Nasional', value: 'nasional' },
    { label: 'Lokal', value: 'lokal' },
    { label: 'Peminatan', value: 'peminatan' },
];

const shake = reactive({});

watch(() => form.errors, (errors) => {
    const values = Object.values(errors).filter(Boolean);
    if (values.length) showError(values[0]);
    for (const key of Object.keys(errors)) {
        if (errors[key]) shake[key] = true;
    }
}, { deep: true });

const onAnimEnd = (field) => { shake[field] = false; };

const onSearch = () => {
    router.get('/subjects', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus mata pelajaran ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/subjects/${id}`),
    });
};

const submit = () => {
    form.post('/subjects', {
        preserveState: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <div class="space-y-4">
        <h1 class="text-2xl font-bold">Mata Pelajaran</h1>

        <form @submit.prevent="submit" class="bg-surface-card rounded-xl border border-border p-4 flex items-end gap-4 flex-wrap">
            <div class="min-w-36">
                <label class="block text-sm font-medium mb-1">Kode *</label>
                <InputText v-model="form.kode" class="w-full" placeholder="MPL-001" :invalid="!!form.errors.kode" :class="{ 'animate-shake': shake.kode }" @animationend="onAnimEnd('kode')" />
            </div>
            <div class="min-w-48 flex-1">
                <label class="block text-sm font-medium mb-1">Nama *</label>
                <InputText v-model="form.nama" class="w-full" :invalid="!!form.errors.nama" :class="{ 'animate-shake': shake.nama }" @animationend="onAnimEnd('nama')" />
            </div>
            <div class="min-w-48">
                <label class="block text-sm font-medium mb-1">Jurusan</label>
                <Select v-model="form.department_id" :options="departments" option-value="id" option-label="nama" class="w-full" placeholder="Pilih" show-clear :invalid="!!form.errors.department_id" :class="{ 'animate-shake': shake.department_id }" @animationend="onAnimEnd('department_id')" />
            </div>
            <div class="min-w-36">
                <label class="block text-sm font-medium mb-1">Jenis *</label>
                <Select v-model="form.jenis" :options="jenisOptions" option-value="value" option-label="label" class="w-full" placeholder="Pilih" :invalid="!!form.errors.jenis" :class="{ 'animate-shake': shake.jenis }" @animationend="onAnimEnd('jenis')" />
            </div>
            <div class="min-w-32">
                <label class="block text-sm font-medium mb-1">Jam/Minggu *</label>
                <InputNumber v-model="form.jam_per_minggu" class="w-full" :min="0" :max="40" :invalid="!!form.errors.jam_per_minggu" :class="{ 'animate-shake': shake.jam_per_minggu }" @animationend="onAnimEnd('jam_per_minggu')" />
            </div>
            <div class="flex items-center gap-2 mb-1">
                <ToggleSwitch v-model="form.is_praktik" input-id="is_praktik" />
                <label for="is_praktik" class="text-sm font-medium whitespace-nowrap">Praktik</label>
            </div>
            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>

        <div class="flex items-center gap-2">
            <InputText v-model="search" placeholder="Cari mata pelajaran..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!subjects?.data?.length" :loading="false">
            <DataTable :value="subjects?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (subjects?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="kode" header="Kode" />
                <Column field="nama" header="Mata Pelajaran" />
                <Column field="department.nama" header="Jurusan" />
                <Column header="Jenis">
                    <template #body="{ data }">
                        <Tag :value="data.jenis" :severity="data.jenis === 'nasional' ? 'info' : data.jenis === 'lokal' ? 'warn' : 'success'" />
                    </template>
                </Column>
                <Column field="jam_per_minggu" header="Jam/Minggu" />
                <Column header="Praktik">
                    <template #body="{ data }">
                        <i :class="['pi', data.is_praktik ? 'pi-check text-green-500' : 'pi-times text-red-500']"></i>
                    </template>
                </Column>
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/subjects/${data.id}/edit`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="subjects?.data?.length">
            <span v-if="subjects?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(subjects.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ subjects?.current_page ?? 1 }} / {{ subjects?.last_page ?? 1 }}</span>
            <span v-if="subjects?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(subjects.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
