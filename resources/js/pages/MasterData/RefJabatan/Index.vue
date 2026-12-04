<script setup>
import { useForm, router } from '@inertiajs/vue3';
import { watch } from 'vue';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import ToggleSwitch from 'primevue/toggleswitch';
import Tag from 'primevue/tag';
import { useConfirm } from 'primevue/useconfirm';
import { ref } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    jabatans: Object,
});

const confirm = useConfirm();



const search = ref('');

const onSearch = () => {
    router.get('/ref-jabatan', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus jabatan ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/ref-jabatan/${id}`),
    });
};

const form = useForm({
    kode: '',
    nama: '',
    level: null,
    kategori: null,
    status: true,
});

function generateKode(nama) {
    if (!nama) return '';
    const words = nama.trim().split(/\s+/);
    if (words.length === 1) {
        return words[0].toUpperCase().substring(0, 6);
    }
    return words[0].toUpperCase().substring(0, 3)
        + words[1].toUpperCase().substring(0, 3);
}

watch(() => form.nama, (val) => {
    form.kode = generateKode(val);
});

const levelOptions = [
    { label: 'Sekolah', value: 'sekolah' },
    { label: 'Jurusan', value: 'jurusan' },
    { label: 'Ekskul', value: 'ekskul' },
];

const kategoriOptions = [
    { label: 'Struktural', value: 'struktural' },
    { label: 'Wali Kelas', value: 'wali_kelas' },
    { label: 'Pembina', value: 'pembina' },
    { label: 'Lainnya', value: 'lainnya' },
];

const submit = () => {
    form.post('/ref-jabatan', {
        preserveState: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div>
            <h1 class="text-2xl font-bold">Referensi Jabatan</h1>
            <p class="text-sm text-text-secondary mt-1">Daftar jabatan / tugas tambahan untuk guru</p>
        </div>

        <form @submit.prevent="submit" class="bg-surface-card rounded-xl border border-border p-4 flex items-end gap-4 flex-wrap">
            <div class="min-w-48 flex-1">
                <label class="block text-sm font-medium mb-1">Nama Jabatan *</label>
                <InputText v-model="form.nama" class="w-full" placeholder="Kepala Sekolah" :invalid="!!form.errors.nama" />
                <small v-if="form.errors.nama" class="text-red-500">{{ form.errors.nama }}</small>
            </div>
            <div class="min-w-36">
                <label class="block text-sm font-medium mb-1">Level</label>
                <Select v-model="form.level" :options="levelOptions" optionLabel="label" optionValue="value"
                    class="w-full" placeholder="Pilih" :invalid="!!form.errors.level" />
            </div>
            <div class="min-w-36">
                <label class="block text-sm font-medium mb-1">Kategori</label>
                <Select v-model="form.kategori" :options="kategoriOptions" optionLabel="label" optionValue="value"
                    class="w-full" placeholder="Pilih" :invalid="!!form.errors.kategori" />
            </div>
            <div class="flex items-center gap-2 mb-1">
                <ToggleSwitch v-model="form.status" input-id="inline_status" />
                <label for="inline_status" class="text-sm font-medium whitespace-nowrap">Aktif</label>
            </div>
            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>

        <div class="flex items-center gap-2">
            <InputText v-model="search" placeholder="Cari..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!jabatans?.data?.length" title="Data Jabatan">
            <DataTable :value="jabatans?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (jabatans?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="kode" header="Kode" />
                <Column field="nama" header="Nama Jabatan" />
                <Column header="Level">
                    <template #body="{ data }">
                        <Tag v-if="data.level" :value="data.level" severity="info" />
                        <span v-else class="text-sm text-muted-color">-</span>
                    </template>
                </Column>
                <Column header="Kategori">
                    <template #body="{ data }">
                        <Tag v-if="data.kategori" :value="data.kategori" severity="warn" />
                        <span v-else class="text-sm text-muted-color">-</span>
                    </template>
                </Column>
                <Column field="deskripsi" header="Deskripsi" />
                <Column field="urutan" header="Urutan" />
                <Column header="Status">
                    <template #body="{ data }">
                        <Tag :value="data.status ? 'Aktif' : 'Nonaktif'" :severity="data.status ? 'success' : 'danger'" />
                    </template>
                </Column>
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/ref-jabatan/${data.id}/edit`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="jabatans?.data?.length">
            <span v-if="jabatans?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(jabatans.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ jabatans?.current_page ?? 1 }} / {{ jabatans?.last_page ?? 1 }}</span>
            <span v-if="jabatans?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(jabatans.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
