<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import ToggleSwitch from 'primevue/toggleswitch';
import Button from 'primevue/button';
import { computed, ref } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    year: Object,
});

const isEdit = !!props.year?.id;
const currentYear = new Date().getFullYear();

const yearOptions = ref(
    Array.from({ length: 21 }, (_, i) => {
        const y = currentYear - 10 + i;
        return { label: String(y), value: y };
    })
);

const preview = computed(() => {
    if (form.tahun_awal) {
        const akhir = form.tahun_awal + 1;
        return `${form.tahun_awal}/${akhir}`;
    }
    return '';
});

const form = useForm({
    tahun_awal: props.year?.tahun_awal || currentYear,
    kurikulum: props.year?.kurikulum || '',
    is_active: props.year?.is_active || false,
});

const submit = () => {
    if (isEdit) {
        form.put(`/academic-years/${props.year.id}`);
    } else {
        form.post('/academic-years');
    }
};
</script>

<template>
    <div class="max-w-lg">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/academic-years')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Tahun Akademik</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Tahun Awal</label>
                <Select v-model="form.tahun_awal" :options="yearOptions" optionLabel="label" optionValue="value"
                    class="w-full" placeholder="Pilih tahun" />
                <small v-if="form.errors.tahun_awal" class="text-red-500">{{ form.errors.tahun_awal }}</small>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Kurikulum</label>
                <InputText v-model="form.kurikulum" class="w-full" placeholder="cth: Kurikulum Merdeka" />
                <small v-if="form.errors.kurikulum" class="text-red-500">{{ form.errors.kurikulum }}</small>
            </div>

            <div v-if="preview" class="bg-primary/5 border border-primary/20 rounded-lg px-4 py-3 text-center">
                <span class="text-sm text-muted-color">Tahun Akademik</span>
                <p class="text-xl font-bold text-primary">{{ preview }}</p>
            </div>

            <div class="flex items-center gap-2">
                <ToggleSwitch v-model="form.is_active" input-id="is_active" />
                <label for="is_active" class="text-sm font-medium">Aktif</label>
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" class="w-full" />
        </form>
    </div>
</template>
