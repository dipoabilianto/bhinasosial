<script setup>
import { useForm, router, usePage } from '@inertiajs/vue3';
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
import { ref, watch } from 'vue';
import { useToast } from '@/composables/useToast';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    years: Object,
});

const confirm = useConfirm();


const search = ref('');
const currentYear = new Date().getFullYear();

const yearOptions = ref(
    Array.from({ length: 21 }, (_, i) => {
        const y = currentYear - 10 + i;
        return { label: String(y), value: y };
    })
);

const { showError } = useToast();

const form = useForm({
    tahun_awal: currentYear,
    kurikulum: '',
    is_active: false,
});

watch(() => form.errors, (errors) => {
    const values = Object.values(errors).filter(Boolean);
    if (values.length) showError(values[0]);
}, { deep: true });

const onSearch = () => {
    router.get('/academic-years', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus tahun akademik ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/academic-years/${id}`),
    });
};

const submit = () => {
    form.post('/academic-years', {
        preserveState: true,
        onSuccess: () => form.reset('tahun_awal', 'kurikulum', 'is_active'),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div>
            <h1 class="text-2xl font-bold">Tahun Akademik</h1>
            <p class="text-sm text-text-secondary mt-1">Kelola tahun ajaran sekolah</p>
        </div>

        <form @submit.prevent="submit" class="bg-surface-card rounded-xl border border-border p-4 flex items-end gap-4 flex-wrap">
            <div class="min-w-48 flex-1">
                <label class="block text-sm font-medium mb-1">Tahun Awal</label>
                <Select v-model="form.tahun_awal" :options="yearOptions" optionLabel="label" optionValue="value" class="w-full" placeholder="Pilih tahun" />
            </div>
            <div class="min-w-48 flex-1">
                <label class="block text-sm font-medium mb-1">Kurikulum</label>
                <InputText v-model="form.kurikulum" placeholder="cth: Kurikulum Merdeka" class="w-full" />
            </div>
            <div class="flex items-center gap-2 mb-1">
                <ToggleSwitch v-model="form.is_active" input-id="is_active" />
                <label for="is_active" class="text-sm font-medium whitespace-nowrap">Aktif</label>
            </div>
            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>

        <div class="flex items-center gap-2">
            <InputText v-model="search" placeholder="Cari..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!years?.data?.length">
            <DataTable :value="years?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (years?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="nama" header="Tahun Akademik" />
                <Column field="kurikulum" header="Kurikulum" />
                <Column header="Status">
                    <template #body="{ data }">
                        <Tag :value="data.is_active ? 'Aktif' : 'Tidak'" :severity="data.is_active ? 'success' : 'secondary'" />
                    </template>
                </Column>
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/academic-years/${data.id}/edit`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="years?.data?.length">
            <span v-if="years?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(years.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ years?.current_page ?? 1 }} / {{ years?.last_page ?? 1 }}</span>
            <span v-if="years?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(years.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
