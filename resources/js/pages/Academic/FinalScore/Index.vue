<script setup>
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import InputText from 'primevue/inputtext';
import Tag from 'primevue/tag';
import { ref } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    final_scores: Object,
});

const search = ref('');

const onSearch = () => {
    router.get('/academic/final-scores', { search: search.value }, { preserveState: true });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Nilai Akhir</h1>
        </div>

        <div class="flex items-center gap-2">
            <InputText v-model="search" placeholder="Cari..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!final_scores?.data?.length">
            <DataTable :value="final_scores?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (final_scores?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="student.nis" header="NIS" />
                <Column field="student.nama_lengkap" header="Siswa" />
                <Column field="subject.nama" header="Mapel" />
                <Column field="semester.nama" header="Semester" />
                <Column field="nilai_akhir" header="Nilai Akhir" />
                <Column field="predikat" header="Predikat" />
                <Column field="tuntas" header="Tuntas">
                    <template #body="{ data }">
                        <Tag :value="data.tuntas ? 'Tuntas' : 'Tidak'" :severity="data.tuntas ? 'success' : 'danger'" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>

        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="final_scores?.data?.length">
            <span v-if="final_scores?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(final_scores.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ final_scores?.current_page ?? 1 }} / {{ final_scores?.last_page ?? 1 }}</span>
            <span v-if="final_scores?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(final_scores.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
