<script setup>
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import { useAuth } from '@/composables/useAuth';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    roles: Array,
});

const { can } = useAuth();

function edit(role) {
    router.visit(`/admin/roles/${role.id}/edit`);
}
</script>

<template>
    <div class="space-y-6 max-w-4xl">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Roles & Permissions</h1>
        </div>

        <div class="bg-surface-card rounded-xl border border-border shadow-card">
            <DataTable :value="roles" stripedRows>
                <Column field="name" header="Nama Role">
                    <template #body="{ data }">
                        <span class="font-medium capitalize">{{ data.name.replace('_', ' ') }}</span>
                    </template>
                </Column>
                <Column header="Permissions">
                    <template #body="{ data }">
                        <span class="text-sm text-muted-color">{{ data.permissions_count }} permission</span>
                    </template>
                </Column>
                <Column header="Jumlah User">
                    <template #body="{ data }">
                        <span class="text-sm font-medium">{{ data.users_count }}</span>
                    </template>
                </Column>
                <Column header="Aksi" style="width: 100px">
                    <template #body="{ data }">
                        <Button v-if="can('system.settings')" icon="pi pi-pencil" severity="info" text
                            @click="edit(data)" v-tooltip="'Edit Permission'" />
                    </template>
                </Column>
            </DataTable>
        </div>
    </div>
</template>
