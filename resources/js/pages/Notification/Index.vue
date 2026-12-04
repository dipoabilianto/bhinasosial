<script setup>
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import Tag from 'primevue/tag';


defineOptions({ layout: DashboardLayout });

const props = defineProps({
    notifications: Object,
});


const markAsRead = (id) => {
    router.post(`/notifications/${id}/read`, {}, {
        preserveState: true,
        preserveScroll: true,
    });
};

const markAllAsRead = () => {
    router.post('/notifications/read-all', {}, {
        preserveState: true,
        preserveScroll: true,
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Notifikasi</h1>
            <Button label="Tandai Semua Dibaca" icon="pi pi-check-double" severity="secondary" @click="markAllAsRead" />
        </div>

        <BaseTable :empty="!notifications?.data?.length">
            <DataTable :value="notifications?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (notifications?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column header="Status" style="width: 80px">
                    <template #body="{ data }">
                        <div class="flex items-center gap-2">
                            <div :class="['w-2 h-2 rounded-full', data.read_at ? 'bg-transparent' : 'bg-primary']"></div>
                            <Tag v-if="data.read_at" value="Dibaca" severity="secondary" />
                            <Tag v-else value="Baru" severity="info" />
                        </div>
                    </template>
                </Column>
                <Column field="data.message" header="Pesan">
                    <template #body="{ data }">
                        <span :class="data.read_at ? '' : 'font-medium'">{{ data.data.message }}</span>
                    </template>
                </Column>
                <Column field="created_at" header="Waktu" style="width: 180px" />
                <Column header="Aksi" style="width: 100px">
                    <template #body="{ data }">
                        <Button v-if="!data.read_at" icon="pi pi-check" severity="secondary" outlined size="small"
                            label="Baca" @click="markAsRead(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>

        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="notifications?.data?.length">
            <span v-if="notifications?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(notifications.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ notifications?.current_page ?? 1 }} / {{ notifications?.last_page ?? 1 }}</span>
            <span v-if="notifications?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(notifications.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
