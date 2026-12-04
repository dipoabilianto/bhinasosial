<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import MultiSelect from 'primevue/multiselect';
import Tag from 'primevue/tag';
import { useConfirm } from 'primevue/useconfirm';
import { ref, watch, reactive } from 'vue';
import { useToast } from '@/composables/useToast';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    teachers: Object,
    ref_jabatan: Array,
});

const confirm = useConfirm();
const search = ref('');

const { showError } = useToast();

const form = useForm({
    nama_lengkap: '',
    status_kepegawaian: null,
    jabatan_ids: [],
});

const statusKepegawaianOptions = [
    { label: 'PNS', value: 'PNS' },
    { label: 'PPPK', value: 'PPPK' },
    { label: 'GTY', value: 'GTY' },
    { label: 'Honorer Sekolah', value: 'Honorer Sekolah' },
    { label: 'Honorer Yayasan', value: 'Honorer Yayasan' },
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
    router.get('/teachers', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus guru ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/teachers/${id}`),
    });
};

const submit = () => {
    form.post('/teachers', {
        preserveState: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Data Guru</h1>
            <Button label="Tambah" icon="pi pi-plus" @click="router.get('/teachers/create')" />
        </div>

        <form @submit.prevent="submit" class="bg-surface-card rounded-xl border border-border p-4 flex items-end gap-4 flex-wrap">
            <div class="min-w-48 flex-1">
                <label class="block text-sm font-medium mb-1">Nama Lengkap *</label>
                <InputText v-model="form.nama_lengkap" class="w-full" :invalid="!!form.errors.nama_lengkap" :class="{ 'animate-shake': shake.nama_lengkap }" @animationend="onAnimEnd('nama_lengkap')" />
            </div>
            <div class="min-w-40">
                <label class="block text-sm font-medium mb-1">Status Kepegawaian</label>
                <Select v-model="form.status_kepegawaian" :options="statusKepegawaianOptions" optionLabel="label" optionValue="value" class="w-full" placeholder="Pilih" :invalid="!!form.errors.status_kepegawaian" :class="{ 'animate-shake': shake.status_kepegawaian }" @animationend="onAnimEnd('status_kepegawaian')" />
            </div>
            <div class="min-w-48">
                <label class="block text-sm font-medium mb-1">Jabatan / Tugas Tambahan</label>
                <MultiSelect v-model="form.jabatan_ids" :options="ref_jabatan || []" optionLabel="nama" optionValue="id" class="w-full" placeholder="Pilih" filter :invalid="!!form.errors.jabatan_ids" :class="{ 'animate-shake': shake.jabatan_ids }" @animationend="onAnimEnd('jabatan_ids')" />
            </div>
            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>

        <div class="flex items-center gap-2">
            <InputText v-model="search" placeholder="Cari nama/NIK..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!teachers?.data?.length" :loading="false">
            <DataTable :value="teachers?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (teachers?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="nama_lengkap" header="Nama" />
                <Column field="nuptk" header="NUPTK" />
                <Column header="Email">
                    <template #body="{ data }">
                        <span class="text-sm">{{ data.email || data.user?.email || '-' }}</span>
                    </template>
                </Column>
                <Column header="Tugas Tambahan">
                    <template #body="{ data }">
                        <div class="flex flex-col gap-1">
                            <Tag v-for="jab in data.jabatans || []" :key="jab.id" :value="jab.nama" severity="info" />
                            <span v-if="!data.jabatans?.length" class="text-sm text-muted-color">-</span>
                        </div>
                    </template>
                </Column>
                <Column header="Status">
                    <template #body="{ data }">
                        <Tag :value="data.status ? 'Aktif' : 'Nonaktif'" :severity="data.status ? 'success' : 'danger'" />
                    </template>
                </Column>
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/teachers/${data.id}/edit`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="teachers?.data?.length">
            <span v-if="teachers?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(teachers.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ teachers?.current_page ?? 1 }} / {{ teachers?.last_page ?? 1 }}</span>
            <span v-if="teachers?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(teachers.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>

<style scoped>
:deep(.p-datatable-tbody td) {
    vertical-align: top;
}
</style>
