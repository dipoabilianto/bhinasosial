<script setup>
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import Tag from 'primevue/tag';
import { useConfirm } from 'primevue/useconfirm';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    announcements: Object,
});

const confirm = useConfirm();

const destroy = (id) => {
    confirm.require({
        message: 'Hapus pengumuman ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/website/announcements/${id}`),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Pengumuman</h1>
                <p class="text-sm text-text-secondary mt-1">Kelola pengumuman untuk pengguna</p>
            </div>
            <Button label="Tambah Pengumuman" icon="pi pi-plus" @click="router.get('/website/announcements/create')" />
        </div>

        <BaseTable :empty="!announcements?.data?.length" title="Daftar Pengumuman">
            <DataTable :value="announcements?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (announcements?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="judul" header="Judul" />
                <Column field="target_role" header="Target">
                    <template #body="{ data }">
                        {{ data.target_role || 'Semua' }}
                    </template>
                </Column>
                <Column header="Status">
                    <template #body="{ data }">
                        <Tag :value="data.status" :severity="data.status === 'published' ? 'success' : 'warn'" />
                    </template>
                </Column>
                <Column header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/website/announcements/${data.id}/edit`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>
        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="announcements?.data?.length">
            <span v-if="announcements?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(announcements.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ announcements?.current_page ?? 1 }} / {{ announcements?.last_page ?? 1 }}</span>
            <span v-if="announcements?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(announcements.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
