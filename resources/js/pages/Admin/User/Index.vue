<script setup>
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import Tag from 'primevue/tag';
import { useAuth } from '@/composables/useAuth';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    users: Object,
});

const { can } = useAuth();

function edit(user) {
    router.visit(`/admin/users/${user.id}/edit`);
}
</script>

<template>
    <div class="space-y-6 max-w-5xl">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Users</h1>
        </div>

        <div class="bg-surface-card rounded-xl border border-border shadow-card">
            <DataTable :value="users.data" stripedRows>
                <Column field="name" header="Nama" />
                <Column field="email" header="Email" />
                <Column field="username" header="Username" />
                <Column header="Tipe">
                    <template #body="{ data }">
                        <span class="text-sm text-muted-color">{{ data.userable_type || '-' }}</span>
                    </template>
                </Column>
                <Column header="Roles">
                    <template #body="{ data }">
                        <div class="flex flex-wrap gap-1">
                            <Tag v-for="role in data.roles" :key="role" :value="role"
                                :severity="role === 'super_admin' ? 'danger' : role === 'guru' ? 'info' : 'success'"
                                class="capitalize" />
                        </div>
                    </template>
                </Column>
                <Column header="Status" style="width: 100px">
                    <template #body="{ data }">
                        <Tag :value="data.is_active ? 'Aktif' : 'Nonaktif'"
                            :severity="data.is_active ? 'success' : 'secondary'" />
                    </template>
                </Column>
                <Column v-if="can('system.settings')" header="Aksi" style="width: 80px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="info" text @click="edit(data)"
                            v-tooltip="'Atur Role'" />
                    </template>
                </Column>
            </DataTable>
        </div>

        <div v-if="users.last_page > 1" class="flex justify-center gap-2">
            <Button v-for="page in users.last_page" :key="page"
                :label="String(page)" :severity="page === users.current_page ? 'primary' : 'secondary'"
                size="small" @click="router.visit(`/admin/users?page=${page}`)" />
        </div>
    </div>
</template>
