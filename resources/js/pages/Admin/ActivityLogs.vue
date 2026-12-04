<script setup>
import { router, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import Tag from 'primevue/tag';
import Button from 'primevue/button';
import { ref, computed } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    logs: Object,
});

const search = ref('');
const logName = ref(null);
const event = ref(null);

const user = computed(() => usePage().props.auth?.user);
const canViewAll = computed(() => usePage().props.auth?.permissions?.includes('system.logs'));

const logNameOptions = [
    { label: 'Semua', value: null },
    { label: 'Default', value: 'default' },
];

const eventOptions = [
    { label: 'Semua Event', value: null },
    { label: 'Created', value: 'created' },
    { label: 'Updated', value: 'updated' },
    { label: 'Deleted', value: 'deleted' },
];

const eventSeverity = (event) => {
    const map = { created: 'success', updated: 'info', deleted: 'danger' };
    return map[event] || null;
};

const onSearch = () => {
    router.get('/admin/activity-logs', {
        search: search.value,
        log_name: logName.value,
        event: event.value,
    }, { preserveState: true });
};

const onFilterChange = () => {
    onSearch();
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center gap-3">
            <i class="pi pi-history text-primary text-2xl"></i>
            <div>
                <h1 class="text-2xl font-bold">Log Activity</h1>
                <p class="text-sm text-muted-color">Riwayat aktivitas pengguna dalam sistem.</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <InputText v-model="search" placeholder="Cari aktivitas..." @keyup.enter="onSearch" class="flex-1 min-w-[200px]" />
            <Select v-model="event" :options="eventOptions" option-value="value" option-label="label" class="w-40"
                @update:model-value="onFilterChange" placeholder="Event" show-clear />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!logs?.data?.length">
            <DataTable :value="logs?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (logs?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="created_at" header="Waktu" style="width:160px">
                    <template #body="{ data }">
                        <span :title="data.created_at">{{ data.created_ago }}</span>
                    </template>
                </Column>
                <Column v-if="canViewAll" field="causer" header="User" style="width:160px">
                    <template #body="{ data }">
                        {{ data.causer?.name || 'System' }}
                    </template>
                </Column>
                <Column field="description" header="Deskripsi" />
                <Column field="event" header="Event" style="width:100px">
                    <template #body="{ data }">
                        <Tag v-if="data.event" :value="data.event" :severity="eventSeverity(data.event)" />
                    </template>
                </Column>
                <Column field="subject_type" header="Modul" style="width:120px">
                    <template #body="{ data }">
                        <span v-if="data.subject_type" class="text-sm text-muted-color">
                            {{ data.subject_type }}
                            <span v-if="data.subject_name" class="text-color">— {{ data.subject_name }}</span>
                        </span>
                    </template>
                </Column>
            </DataTable>
        </BaseTable>

        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="logs?.data?.length">
            <span v-if="logs?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(logs.prev_page_url)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ logs?.current_page ?? 1 }} / {{ logs?.last_page ?? 1 }}</span>
            <span v-if="logs?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="router.get(logs.next_page_url)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
