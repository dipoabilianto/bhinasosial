<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Button from 'primevue/button';
import MultiSelect from 'primevue/multiselect';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    user: Object,
    all_roles: Array,
    user_roles: Array,
});

const form = useForm({
    roles: [...(props.user_roles || [])],
});

function submit() {
    form.put(`/admin/users/${props.user.id}`, {
        preserveScroll: true,
    });
}

function back() {
    router.visit('/admin/users');
}
</script>

<template>
    <div class="space-y-6 max-w-2xl">
        <div class="flex items-center gap-3">
            <Button icon="pi pi-arrow-left" text @click="back" />
            <h1 class="text-2xl font-bold">Atur Role User</h1>
        </div>

        <div class="bg-surface-card rounded-xl border border-border p-6 shadow-card space-y-4">
            <div class="grid grid-cols-2 gap-4 pb-4 border-b border-border">
                <div>
                    <label class="block text-sm text-muted-color">Nama</label>
                    <span class="font-medium">{{ user.name }}</span>
                </div>
                <div>
                    <label class="block text-sm text-muted-color">Email</label>
                    <span class="font-medium">{{ user.email }}</span>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Role</label>
                    <MultiSelect v-model="form.roles" :options="all_roles" placeholder="Pilih role..."
                        class="w-full" display="chip" />
                    <small class="text-muted-color">User bisa punya lebih dari 1 role. Centang sesuai kebutuhan.</small>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <Button label="Batal" severity="secondary" @click="back" />
                    <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
                </div>
            </form>
        </div>
    </div>
</template>
