<script setup>
import { computed } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    role: Object,
    permissions_grouped: Object,
    role_permissions: Array,
});

const form = useForm({
    permissions: [...(props.role_permissions || [])],
});

const permissionLabels = {
    'master-data.read': 'Melihat Data Master',
    'master-data.create': 'Menambah Data Master',
    'master-data.update': 'Mengubah Data Master',
    'master-data.delete': 'Menghapus Data Master',
    'master-management.read': 'Melihat Manajemen Master',
    'master-management.create': 'Menambah Manajemen Master',
    'master-management.update': 'Mengubah Manajemen Master',
    'master-management.delete': 'Menghapus Manajemen Master',
    'academic.read': 'Melihat Akademik',
    'academic.create': 'Menambah Akademik',
    'academic.update': 'Mengubah Akademik',
    'academic.delete': 'Menghapus Akademik',
    'academic.approve': 'Menyetujui Akademik',
    'report.read': 'Melihat Laporan',
    'report.create': 'Menambah Laporan',
    'report.export': 'Mengekspor Laporan',
    'website.manage': 'Mengelola Website',
    'ppdb.manage': 'Mengelola PPDB',
    'system.settings': 'Pengaturan Sistem',
    'system.backup': 'Backup Sistem',
    'system.logs': 'Log Aktivitas',
    'keylock.bypass': 'Akses Tanpa Dialog',
    'keylock.generate': 'Membuat Key Verifikasi',
};

const permissionGroups = computed(() => {
    const entries = Object.entries(props.permissions_grouped || {});
    return entries.map(([group, items]) => ({
        group,
        items: Array.isArray(items) ? items : (items || []),
    }));
});

function togglePermission(name) {
    const idx = form.permissions.indexOf(name);
    if (idx >= 0) {
        form.permissions.splice(idx, 1);
    } else {
        form.permissions.push(name);
    }
}

function toggleGroup(groupName) {
    const group = permissionGroups.value.find(g => g.group === groupName);
    if (!group) return;
    const allChecked = group.items.every(p => form.permissions.includes(p.name));
    if (allChecked) {
        form.permissions = form.permissions.filter(p => !group.items.some(gp => gp.name === p));
    } else {
        for (const p of group.items) {
            if (!form.permissions.includes(p.name)) {
                form.permissions.push(p.name);
            }
        }
    }
}

function isGroupChecked(groupName) {
    const group = permissionGroups.value.find(g => g.group === groupName);
    if (!group) return false;
    return group.items.length > 0 && group.items.every(p => form.permissions.includes(p.name));
}

function submit() {
    form.put(`/admin/roles/${props.role.id}`, {
        preserveScroll: true,
    });
}

function back() {
    router.visit('/admin/roles');
}
</script>

<template>
    <div class="space-y-6 max-w-3xl">
        <div class="flex items-center gap-3">
            <Button icon="pi pi-arrow-left" text @click="back" />
            <h1 class="text-2xl font-bold capitalize">{{ role.name.replace('_', ' ') }}</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div v-for="(group, gi) in permissionGroups" :key="gi"
                class="bg-surface-card rounded-xl border border-border p-5 shadow-card space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-border cursor-pointer select-none"
                    @click="toggleGroup(group.group)">
                    <div class="flex items-center gap-2">
                        <i :class="['pi text-sm transition-transform', isGroupChecked(group.group) ? 'pi-check-circle text-primary' : 'pi-circle text-muted-color']"></i>
                        <span class="font-semibold text-base capitalize">{{ group.group.replace('-', ' ') }}</span>
                    </div>
                    <span class="text-xs text-muted-color">
                        {{ group.items.filter(p => form.permissions.includes(p.name)).length }}/{{ group.items.length }}
                    </span>
                </div>

                <div class="flex flex-wrap gap-2 pl-2">
                    <div v-for="(perm, pi) in group.items" :key="pi"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg cursor-pointer transition-colors text-sm"
                        :class="form.permissions.includes(perm.name)
                            ? 'bg-primary/10 text-primary border border-primary/20'
                            : 'bg-surface-hover text-muted-color border border-transparent hover:border-border'"
                        @click="togglePermission(perm.name)">
                        <i :class="['pi text-xs', form.permissions.includes(perm.name) ? 'pi-check-circle' : 'pi-circle']"></i>
                        <span>{{ permissionLabels[perm.name] || perm.name }}</span>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <Button label="Batal" severity="secondary" @click="back" />
                <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
            </div>
        </form>
    </div>
</template>
