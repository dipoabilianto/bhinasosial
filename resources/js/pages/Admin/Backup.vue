<script setup>
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Button from 'primevue/button';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import { useConfirm } from 'primevue/useconfirm';
import { ref } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    backups: Array,
});

const confirm = useConfirm();
const creating = ref(false);

const createBackup = () => {
    creating.value = true;
    router.post('/admin/backups', {}, {
        preserveScroll: true,
        onFinish: () => { creating.value = false; },
    });
};

const downloadBackup = (path) => {
    window.open(`/admin/backups/download/${encodeURIComponent(path)}`, '_blank');
};

const confirmDelete = (path, name) => {
    confirm.require({
        message: `Hapus backup "${name}"?`,
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/admin/backups/${encodeURIComponent(path)}`, { preserveScroll: true }),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <i class="pi pi-database text-primary text-2xl"></i>
                <div>
                    <h1 class="text-2xl font-bold">Backup & Restore</h1>
                    <p class="text-sm text-muted-color">Kelola backup database dan file sistem.</p>
                </div>
            </div>
            <Button
                label="Buat Backup"
                icon="pi pi-plus"
                :loading="creating"
                @click="createBackup"
            />
        </div>

        <div class="bg-surface-card rounded-xl border border-border p-4 text-sm text-muted-color space-y-1">
            <p>Backup mencakup database dan file sistem (kecuali vendor, node_modules, framework cache).</p>
            <p>File disimpan di <code class="text-xs bg-surface-hover px-1.5 py-0.5 rounded">storage/app/private</code>.</p>
        </div>

        <div class="bg-surface-card rounded-xl border border-border overflow-hidden">
            <DataTable :value="backups || []" striped-rows>
                <Column field="name" header="Nama File" sortable />
                <Column field="size_formatted" header="Ukuran" style="width:100px" sortable />
                <Column field="last_modified_formatted" header="Dibuat" style="width:180px" sortable />
                <Column header="Aksi" style="width:160px">
                    <template #body="{ data }">
                        <Button icon="pi pi-download" severity="secondary" outlined size="small"
                            @click="downloadBackup(data.path)" v-tooltip.top="'Download'" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="confirmDelete(data.path, data.name)" v-tooltip.top="'Hapus'" />
                    </template>
                </Column>
            </DataTable>
            <div v-if="!backups?.length" class="text-center py-12 text-muted-color">
                <i class="pi pi-inbox text-4xl block mb-2"></i>
                <p>Belum ada backup. Klik "Buat Backup" untuk memulai.</p>
            </div>
        </div>
    </div>
</template>
