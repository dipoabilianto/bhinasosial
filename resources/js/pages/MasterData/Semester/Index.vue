<script setup>
import { useForm, router } from '@inertiajs/vue3';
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
import { ref, computed, watch, reactive } from 'vue';
import { useToast } from '@/composables/useToast';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    semesters: Object,
    academic_years: Array,
    existing_semesters: Object,
});

const confirm = useConfirm();


const search = ref('');

const existingCount = computed(() => {
    if (!form.academic_year_id) return 0;
    return props.existing_semesters?.[form.academic_year_id] || 0;
});

const isComplete = computed(() => existingCount.value >= 2);

const semesterLabel = computed(() => {
    if (!form.academic_year_id) return '';
    return existingCount.value === 0 ? 'Ganjil' : 'Genap';
});

const { showError } = useToast();

const form = useForm({
    academic_year_id: null,
    tanggal_mulai: '',
    tanggal_selesai: '',
    is_active: true,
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
    router.get('/semesters', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus semester ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/semesters/${id}`),
    });
};

const submit = () => {
    if (isComplete.value) return;
    form.post('/semesters', {
        preserveState: true,
        onSuccess: () => form.reset('tanggal_mulai', 'tanggal_selesai'),
    });
};
</script>

<template>
    <div class="space-y-4">
        <h1 class="text-2xl font-bold">Semester</h1>

        <form @submit.prevent="submit" class="bg-surface-card rounded-xl border border-border p-4">
            <div class="flex items-end gap-4 flex-wrap">
                <div class="min-w-48 flex-1">
                    <label class="block text-sm font-medium mb-1">Tahun Akademik *</label>
                    <Select v-model="form.academic_year_id" :options="academic_years" option-label="nama" option-value="id" class="w-full" placeholder="Pilih tahun akademik" :invalid="!!form.errors.academic_year_id" :class="{ 'animate-shake': shake.academic_year_id }" @animationend="onAnimEnd('academic_year_id')" />
                </div>
                <div class="min-w-36">
                    <label class="block text-sm font-medium mb-1">Mulai *</label>
                    <InputText v-model="form.tanggal_mulai" type="date" class="w-full" :invalid="!!form.errors.tanggal_mulai" :class="{ 'animate-shake': shake.tanggal_mulai }" @animationend="onAnimEnd('tanggal_mulai')" />
                </div>
                <div class="min-w-36">
                    <label class="block text-sm font-medium mb-1">Selesai *</label>
                    <InputText v-model="form.tanggal_selesai" type="date" class="w-full" :invalid="!!form.errors.tanggal_selesai" :class="{ 'animate-shake': shake.tanggal_selesai }" @animationend="onAnimEnd('tanggal_selesai')" />
                </div>
                <div class="flex items-center gap-2 mb-1">
                    <ToggleSwitch v-model="form.is_active" input-id="is_active" />
                    <label for="is_active" class="text-sm font-medium whitespace-nowrap">Aktif</label>
                </div>
                <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" :disabled="isComplete" />
            </div>
            <div v-if="form.academic_year_id" class="mt-2 text-xs text-muted-color">
                <span v-if="isComplete">Semua semester sudah lengkap</span>
                <span v-else>Semester <strong>{{ semesterLabel }}</strong></span>
            </div>
        </form>

        <div class="flex items-center gap-2">
            <InputText v-model="search" placeholder="Cari..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!semesters?.data?.length">
            <DataTable :value="semesters?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (semesters?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="academic_year.nama" header="Tahun Akademik" />
                <Column field="nama" header="Semester" />
                <Column header="Mulai">
                    <template #body="{ data }">
                        <span class="text-sm">{{ new Date(data.tanggal_mulai).toLocaleDateString('id-ID') }}</span>
                    </template>
                </Column>
                <Column header="Selesai">
                    <template #body="{ data }">
                        <span class="text-sm">{{ new Date(data.tanggal_selesai).toLocaleDateString('id-ID') }}</span>
                    </template>
                </Column>
                <Column header="Aktif">
                    <template #body="{ data }">
                        <Tag :value="data.is_active ? 'Aktif' : 'Tidak'" :severity="data.is_active ? 'success' : 'danger'" />
                    </template>
                </Column>
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <div class="flex gap-1">
                            <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                                @click="router.get(`/semesters/${data.id}/edit`)" />
                            <Button icon="pi pi-trash" severity="danger" outlined size="small"
                                @click="destroy(data.id)" />
                        </div>
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="semesters?.data?.length">
            <span v-if="semesters?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(semesters.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ semesters?.current_page ?? 1 }} / {{ semesters?.last_page ?? 1 }}</span>
            <span v-if="semesters?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(semesters.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
