<script setup>
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Button from 'primevue/button';
import Tag from 'primevue/tag';
import { useConfirm } from 'primevue/useconfirm';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    templates: Array,
});

const confirm = useConfirm();

const destroy = (id) => {
    confirm.require({
        message: 'Hapus template ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/correspondence/templates/${id}`),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Template Surat</h1>
                <p class="text-sm text-text-secondary mt-1">Kelola template surat</p>
            </div>
            <Button label="Tambah Template" icon="pi pi-plus" @click="router.get('/correspondence/templates/create')" />
        </div>

        <div class="bg-surface-card rounded-xl border border-border overflow-hidden">
            <table v-if="templates?.length" class="w-full text-sm">
                <thead>
                    <tr class="bg-surface-ground border-b border-border">
                        <th class="text-left p-3">Nama</th>
                        <th class="text-left p-3">Status</th>
                        <th class="text-left p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="t in templates" :key="t.id" class="border-b border-border/50 hover:bg-surface-ground/50">
                        <td class="p-3 font-medium">{{ t.nama }}</td>
                        <td class="p-3">
                            <Tag :value="t.status" :severity="t.status === 'aktif' ? 'success' : 'warn'" />
                        </td>
                        <td class="p-3">
                            <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                                @click="router.get(`/correspondence/templates/${t.id}/edit`)" />
                            <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                                @click="destroy(t.id)" />
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-else class="p-6 text-center text-text-secondary">Belum ada template.</div>
        </div>
    </div>
</template>
