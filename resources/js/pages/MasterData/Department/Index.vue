<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import { useConfirm } from 'primevue/useconfirm';
import { ref, computed, watch, reactive } from 'vue';
import { useToast } from '@/composables/useToast';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    departments: Object,
});

const confirm = useConfirm();
const search = ref('');

const { showError, showSuccess } = useToast();

const form = useForm({
    kode: '',
    nama: '',
    deskripsi: '',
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
    router.get('/departments', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus jurusan ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/departments/${id}`),
    });
};

const submit = () => {
    form.post('/departments', {
        preserveState: true,
        onSuccess: () => form.reset(),
    });
};

const expandedId = ref(null);
const expandedRows = computed(() => expandedId.value ? [expandedId.value] : []);

const skillForm = useForm({
    department_id: null,
    kode: '',
    nama: '',
    deskripsi: '',
});

const onRowToggle = (event) => {
    const id = event.data.id;
    expandedId.value = expandedId.value === id ? null : id;
    skillForm.reset('kode', 'nama', 'deskripsi');
};

const submitSkill = (departmentId) => {
    skillForm.department_id = departmentId;
    skillForm.post('/competency-skills', {
        preserveState: true,
        onSuccess: () => skillForm.reset('kode', 'nama', 'deskripsi'),
    });
};

const editingSkill = ref(null);

const editForm = useForm({
    kode: '',
    nama: '',
    deskripsi: '',
});

const startEdit = (skill) => {
    editingSkill.value = skill.id;
    editForm.kode = skill.kode;
    editForm.nama = skill.nama;
    editForm.deskripsi = skill.deskripsi || '';
};

const cancelEdit = () => {
    editingSkill.value = null;
    editForm.reset();
};

const saveEdit = (skillId) => {
    editForm.put(`/competency-skills/${skillId}`, {
        preserveState: true,
        onSuccess: () => {
            editingSkill.value = null;
            editForm.reset();
        },
    });
};

const destroySkill = (id) => {
    confirm.require({
        message: 'Hapus kompetensi keahlian ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/competency-skills/${id}`),
    });
};
</script>

<template>
    <div class="space-y-4">
        <h1 class="text-2xl font-bold">Jurusan</h1>

        <form @submit.prevent="submit" class="bg-surface-card rounded-xl border border-border p-4 flex items-end gap-4 flex-wrap">
            <div class="flex-1 min-w-48">
                <label class="block text-sm font-medium mb-1">Nama Jurusan *</label>
                <InputText v-model="form.nama" class="w-full" :invalid="!!form.errors.nama" :class="{ 'animate-shake': shake.nama }" @animationend="onAnimEnd('nama')" />
            </div>
            <div class="w-40">
                <label class="block text-sm font-medium mb-1">Kode Jurusan *</label>
                <InputText v-model="form.kode" class="w-full" placeholder="AKL, OTKP, BDP" :invalid="!!form.errors.kode" :class="{ 'animate-shake': shake.kode }" @animationend="onAnimEnd('kode')" />
            </div>
            <div class="flex-1 min-w-48">
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <InputText v-model="form.deskripsi" class="w-full" />
            </div>
            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>

        <div class="flex items-center gap-2">
            <InputText v-model="search" placeholder="Cari..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!departments?.data?.length" :loading="false">
            <DataTable :value="departments?.data || []" striped-rows
                :expandedRows="expandedRows" dataKey="id"
                @rowToggle="onRowToggle">
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (departments?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column :expander="true" style="width: 40px" />
                <Column field="kode" header="Kode" />
                <Column field="nama" header="Nama Jurusan" />
                <Column field="competency_skills_count" header="Kompetensi" />
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/departments/${data.id}/edit`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>

                <template #expansion="{ data }">
                    <div class="p-4 space-y-4">
                        <div class="flex items-center gap-2">
                            <i class="pi pi-cog text-primary text-lg"></i>
                            <span class="font-semibold text-sm">Kompetensi Keahlian - {{ data.nama }}</span>
                        </div>

                        <DataTable :value="data.competency_skills || []" size="small" emptyMessage="Belum ada kompetensi keahlian.">
                            <Column field="kode" header="Kode">
                                <template #body="{ data: skill }">
                                    <template v-if="editingSkill === skill.id">
                                        <InputText v-model="editForm.kode" size="small" class="w-20" />
                                    </template>
                                    <template v-else>
                                        <span class="font-mono text-sm">{{ skill.kode }}</span>
                                    </template>
                                </template>
                            </Column>
                            <Column field="nama" header="Nama">
                                <template #body="{ data: skill }">
                                    <template v-if="editingSkill === skill.id">
                                        <InputText v-model="editForm.nama" size="small" class="w-full" />
                                    </template>
                                    <template v-else>
                                        <span class="text-sm">{{ skill.nama }}</span>
                                    </template>
                                </template>
                            </Column>
                            <Column header="Deskripsi">
                                <template #body="{ data: skill }">
                                    <template v-if="editingSkill === skill.id">
                                        <InputText v-model="editForm.deskripsi" size="small" class="w-full" placeholder="Deskripsi" />
                                    </template>
                                    <template v-else>
                                        <span class="text-sm text-muted-color">{{ skill.deskripsi || '—' }}</span>
                                    </template>
                                </template>
                            </Column>
                            <Column header="Aksi" style="width: 100px">
                                <template #body="{ data: skill }">
                                    <template v-if="editingSkill === skill.id">
                                        <Button icon="pi pi-check" severity="success" text size="small" :loading="editForm.processing" @click="saveEdit(skill.id)" />
                                        <Button icon="pi pi-times" severity="secondary" text size="small" @click="cancelEdit" />
                                    </template>
                                    <template v-else>
                                        <Button icon="pi pi-pencil" severity="secondary" text size="small" @click="startEdit(skill)" />
                                        <Button icon="pi pi-trash" severity="danger" text size="small" @click="destroySkill(skill.id)" />
                                    </template>
                                </template>
                            </Column>
                        </DataTable>

                        <form @submit.prevent="submitSkill(data.id)" class="flex gap-2 items-end">
                            <div>
                                <label class="block text-xs text-muted-color mb-0.5">Kode</label>
                                <InputText v-model="skillForm.kode" placeholder="AKL" size="small" class="w-20" :invalid="!!skillForm.errors.kode" />
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs text-muted-color mb-0.5">Nama</label>
                                <InputText v-model="skillForm.nama" placeholder="Nama kompetensi" size="small" class="w-full" :invalid="!!skillForm.errors.nama" />
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs text-muted-color mb-0.5">Deskripsi</label>
                                <InputText v-model="skillForm.deskripsi" placeholder="Deskripsi (opsional)" size="small" class="w-full" />
                            </div>
                            <Button type="submit" label="Tambah" icon="pi pi-plus" size="small" :loading="skillForm.processing" />
                        </form>
                    </div>
                </template>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="departments?.data?.length">
            <span v-if="departments?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(departments.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ departments?.current_page ?? 1 }} / {{ departments?.last_page ?? 1 }}</span>
            <span v-if="departments?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(departments.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
