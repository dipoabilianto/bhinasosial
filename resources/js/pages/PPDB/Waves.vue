<script setup>
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Button from 'primevue/button';
import Tag from 'primevue/tag';
import { useConfirm } from 'primevue/useconfirm';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    waves: Array,
});

const confirm = useConfirm();

const destroy = (id) => {
    confirm.require({
        message: 'Hapus gelombang ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/ppdb/waves/${id}`),
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Gelombang PPDB</h1>
                <p class="text-sm text-text-secondary mt-1">Atur gelombang dan jalur pendaftaran</p>
            </div>
            <Button label="Tambah Gelombang" icon="pi pi-plus" @click="router.get('/ppdb/waves/create')" />
        </div>

        <div class="bg-surface-card rounded-xl border border-border overflow-hidden">
            <table v-if="waves?.length" class="w-full text-sm">
                <thead>
                    <tr class="bg-surface-ground border-b border-border">
                        <th class="text-left p-3">Nama</th>
                        <th class="text-left p-3">Jalur</th>
                        <th class="text-left p-3">Tanggal</th>
                        <th class="text-left p-3">Kuota</th>
                        <th class="text-left p-3">Status</th>
                        <th class="text-left p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="w in waves" :key="w.id" class="border-b border-border/50 hover:bg-surface-ground/50">
                        <td class="p-3 font-medium">{{ w.nama }}</td>
                        <td class="p-3">{{ w.jalur }}</td>
                        <td class="p-3">{{ w.tanggal_mulai }} — {{ w.tanggal_selesai }}</td>
                        <td class="p-3">{{ w.kuota }}</td>
                        <td class="p-3">
                            <Tag :value="w.status" :severity="w.status === 'aktif' ? 'success' : 'warn'" />
                        </td>
                        <td class="p-3">
                            <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                                @click="router.get(`/ppdb/waves/${w.id}/edit`)" />
                            <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                                @click="destroy(w.id)" />
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-else class="p-6 text-center text-text-secondary">
                Belum ada gelombang pendaftaran.
            </div>
        </div>
    </div>
</template>
