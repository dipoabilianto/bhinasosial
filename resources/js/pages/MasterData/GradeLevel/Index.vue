<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import { useConfirm } from 'primevue/useconfirm';
import { ref, watch, reactive } from 'vue';
import { useToast } from '@/composables/useToast';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    grade_levels: Object,
});

const confirm = useConfirm();


const search = ref('');

const { showError } = useToast();

const form = useForm({
    tingkat: null,
    nama: '',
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
    router.get('/grade-levels', { search: search.value }, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus tingkat kelas ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/grade-levels/${id}`),
    });
};

const submit = () => {
    form.post('/grade-levels', {
        preserveState: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <div class="space-y-4">
        <h1 class="text-2xl font-bold">Tingkat Kelas</h1>

        <form @submit.prevent="submit" class="bg-surface-card rounded-xl border border-border p-4 flex items-end gap-4 flex-wrap">
            <div class="min-w-32">
                <label class="block text-sm font-medium mb-1">Tingkat *</label>
                <InputNumber v-model="form.tingkat" class="w-full" :min="1" :max="15" :invalid="!!form.errors.tingkat" :class="{ 'animate-shake': shake.tingkat }" @animationend="onAnimEnd('tingkat')" />
            </div>
            <div class="min-w-48 flex-1">
                <label class="block text-sm font-medium mb-1">Nama *</label>
                <InputText v-model="form.nama" class="w-full" placeholder="Kelas 10, Kelas 11, ..." :invalid="!!form.errors.nama" :class="{ 'animate-shake': shake.nama }" @animationend="onAnimEnd('nama')" />
            </div>
            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>

        <div class="flex items-center gap-2">
            <InputText v-model="search" placeholder="Cari..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!grade_levels?.data?.length">
            <DataTable :value="grade_levels?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (grade_levels?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="tingkat" header="Tingkat" />
                <Column field="nama" header="Nama" />
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <div class="flex gap-1">
                            <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                                @click="router.get(`/grade-levels/${data.id}/edit`)" />
                            <Button icon="pi pi-trash" severity="danger" outlined size="small"
                                @click="destroy(data.id)" />
                        </div>
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="grade_levels?.data?.length">
            <span v-if="grade_levels?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(grade_levels.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ grade_levels?.current_page ?? 1 }} / {{ grade_levels?.last_page ?? 1 }}</span>
            <span v-if="grade_levels?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(grade_levels.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
