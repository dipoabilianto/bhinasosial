<script setup>
import { useForm, router, usePage } from '@inertiajs/vue3';
import { ref, watch, reactive, computed } from 'vue';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Tag from 'primevue/tag';
import Dialog from 'primevue/dialog';
import { useConfirm } from 'primevue/useconfirm';
import { useToast } from '@/composables/useToast';
import { useAuth } from '@/composables/useAuth';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    students: Object,
});

const confirm = useConfirm();
const showImportDialog = ref(false);
const importFile = ref(null);
const importing = ref(false);

const search = ref('');

const { showError } = useToast();

const page = usePage();
const { can } = useAuth();
const authUser = page.props.auth?.user;
const isSuperUser = computed(() => authUser?.verification_enabled === true || can('keylock.bypass'));

const isViewOnlyFromUrl = computed(() => {
    const params = new URLSearchParams(page.url.split('?')[1] || '');
    return params.get('view') === '1';
});

const pageOverrides = computed(() => page.props.page_overrides || []);
const isGloballyUnlocked = computed(() => pageOverrides.value.includes('students'));

const isEffectivelyLocked = computed(() => {
    if (isSuperUser.value) return !isGloballyUnlocked.value;
    return isViewOnlyFromUrl.value;
});

const toggleLock = async () => {
    try {
        const res = await fetch('/api/page-override/students/toggle', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': page.props.csrf_token, 'Content-Type': 'application/json' },
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message);
        router.reload({ only: ['page_overrides'] });
    } catch (e) {
        showError(e.message || 'Gagal toggle lock');
    }
};

const form = useForm({
    nis: '',
    nama_lengkap: '',
    nisn: '',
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

const onSearch = () => {
    router.get('/students', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus siswa ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/students/${id}`),
    });
};

const submit = () => {
    form.post('/students', {
        preserveState: true,
        onSuccess: () => form.reset(),
    });
};

const handleImport = () => {
    if (!importFile.value) return;
    importing.value = true;
    const formData = new FormData();
    formData.append('file', importFile.value);
    fetch('/students/import', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '' },
        body: formData,
    })
    .then(res => res.json())
    .then(() => {
        showImportDialog.value = false;
        importFile.value = null;
        window.location.reload();
    })
    .catch(() => {
        showImportDialog.value = false;
        window.location.reload();
    })
    .finally(() => { importing.value = false; });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Data Siswa</h1>
                <p class="text-sm text-text-secondary mt-1">Kelola data siswa aktif dan alumni</p>
            </div>
            <div class="flex items-center gap-2">
                <Button v-if="!isEffectivelyLocked" label="Import Excel" icon="pi pi-file-import" severity="secondary" outlined
                    @click="showImportDialog = true" />
                <Button v-if="!isEffectivelyLocked" label="Tambah" icon="pi pi-plus" @click="router.get('/students/create')" />
                <Button v-if="isSuperUser" :icon="isGloballyUnlocked ? 'pi pi-unlock' : 'pi pi-lock'"
                    :label="isGloballyUnlocked ? 'Unlocked' : 'Locked'" severity="warn" outlined size="small"
                    @click="toggleLock" />
            </div>
        </div>

        <div v-if="isEffectivelyLocked" class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-2 text-sm text-blue-700 flex items-center gap-2">
            <i class="pi pi-eye-slash"></i> Mode Lihat Saja — tidak dapat menambah/mengubah data
        </div>

        <Dialog v-model:visible="showImportDialog" header="Import Data Siswa" modal :style="{ width: '450px' }">
            <div class="space-y-4">
                <p class="text-sm text-muted-color">Upload file Excel (.xlsx, .xls, .csv) dengan kolom: nis,
                    nama_lengkap, nisn, nik, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, alamat, telepon,
                    email, tanggal_masuk</p>
                <input type="file" accept=".xlsx,.xls,.csv"
                    @change="e => importFile = e.target.files?.[0]"
                    class="block w-full text-sm text-color file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-all cursor-pointer">
                <div class="flex justify-end gap-2 mt-4">
                    <Button label="Batal" severity="secondary" @click="showImportDialog = false" />
                    <Button label="Import" icon="pi pi-upload" :loading="importing" @click="handleImport" />
                </div>
            </div>
        </Dialog>

        <form v-if="!isEffectivelyLocked" @submit.prevent="submit" class="bg-surface-card rounded-xl border border-border p-4 flex items-end gap-4 flex-wrap">
            <div class="min-w-36">
                <label class="block text-sm font-medium mb-1">NIS *</label>
                <InputText v-model="form.nis" class="w-full" :invalid="!!form.errors.nis" :class="{ 'animate-shake': shake.nis }" @animationend="onAnimEnd('nis')" />
            </div>
            <div class="min-w-48 flex-1">
                <label class="block text-sm font-medium mb-1">Nama Lengkap *</label>
                <InputText v-model="form.nama_lengkap" class="w-full" :invalid="!!form.errors.nama_lengkap" :class="{ 'animate-shake': shake.nama_lengkap }" @animationend="onAnimEnd('nama_lengkap')" />
            </div>
            <div class="min-w-36">
                <label class="block text-sm font-medium mb-1">NISN</label>
                <InputText v-model="form.nisn" class="w-full" :invalid="!!form.errors.nisn" :class="{ 'animate-shake': shake.nisn }" @animationend="onAnimEnd('nisn')" />
            </div>
            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>

        <div class="flex items-center gap-2">
            <InputText v-model="search" placeholder="Cari nama/NIS..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!students?.data?.length" :loading="false">
            <DataTable :value="students?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (students?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="nis" header="NIS" />
                <Column field="nisn" header="NISN" />
                <Column field="nama_lengkap" header="Nama" />
                <Column field="jenis_kelamin" header="L/P" style="width: 60px" />
                <Column header="Email">
                    <template #body="{ data }">
                        <span class="text-sm">{{ data.email || data.user?.email || '-' }}</span>
                    </template>
                </Column>
                <Column header="Status">
                    <template #body="{ data }">
                        <Tag :value="data.status" :severity="data.status === 'aktif' ? 'success' : 'danger'" />
                    </template>
                </Column>
                <Column v-if="!isEffectivelyLocked" header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/students/${data.id}/edit`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="students?.data?.length">
            <span v-if="students?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(students.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ students?.current_page ?? 1 }} / {{ students?.last_page ?? 1 }}</span>
            <span v-if="students?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(students.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
