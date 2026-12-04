<script setup>
import { useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Select from 'primevue/select';
import Textarea from 'primevue/textarea';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    item: Object,
});

const isEdit = !!props.item?.id;

const form = useForm({
    nama: props.item?.nama || '',
    kategori: props.item?.kategori || null,
    ruang: props.item?.ruang || null,
    kondisi: props.item?.kondisi || 'baik',
    jumlah: props.item?.jumlah ?? 0,
    harga: props.item?.harga ?? null,
    keterangan: props.item?.keterangan || '',
    status: props.item?.status || 'aktif',
});

const kondisiOptions = [
    { label: 'Baik', value: 'baik' },
    { label: 'Rusak Ringan', value: 'rusak_ringan' },
    { label: 'Rusak Berat', value: 'rusak_berat' },
];

const statusOptions = [
    { label: 'Aktif', value: 'aktif' },
    { label: 'Nonaktif', value: 'nonaktif' },
];

const submit = () => {
    if (isEdit) {
        form.put(`/inventory/items/${props.item.id}`);
    } else {
        form.post('/inventory/items');
    }
};
</script>

<template>
    <div class="max-w-2xl">
        <div class="mb-6">
            <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                @click="router.get('/inventory/items')" />
            <h1 class="text-2xl font-bold mt-2">{{ isEdit ? 'Edit' : 'Tambah' }} Barang</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-4 bg-surface-card rounded-xl border border-border p-6">
            <div>
                <label class="block text-sm font-medium mb-1">Nama Barang *</label>
                <InputText v-model="form.nama" class="w-full" placeholder="Nama barang" />
                <small v-if="form.errors.nama" class="text-red-500">{{ form.errors.nama }}</small>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Kategori</label>
                    <InputText v-model="form.kategori" class="w-full" placeholder="Kategori" />
                    <small v-if="form.errors.kategori" class="text-red-500">{{ form.errors.kategori }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Ruang</label>
                    <InputText v-model="form.ruang" class="w-full" placeholder="Lokasi ruang" />
                    <small v-if="form.errors.ruang" class="text-red-500">{{ form.errors.ruang }}</small>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Kondisi</label>
                    <Select v-model="form.kondisi" :options="kondisiOptions" option-value="value" option-label="label" class="w-full" />
                    <small v-if="form.errors.kondisi" class="text-red-500">{{ form.errors.kondisi }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <Select v-model="form.status" :options="statusOptions" option-value="value" option-label="label" class="w-full" />
                    <small v-if="form.errors.status" class="text-red-500">{{ form.errors.status }}</small>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Jumlah *</label>
                    <InputNumber v-model="form.jumlah" class="w-full" :min="0" />
                    <small v-if="form.errors.jumlah" class="text-red-500">{{ form.errors.jumlah }}</small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Harga (Rp)</label>
                    <InputNumber v-model="form.harga" class="w-full" :min="0" :decimal="2" />
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Keterangan</label>
                <Textarea v-model="form.keterangan" class="w-full" rows="2" />
            </div>

            <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
        </form>

        <!-- Mutasi Stok (edit mode) -->
        <div v-if="isEdit" class="mt-8 bg-surface-card rounded-xl border border-border p-6">
            <h2 class="font-semibold mb-4">Mutasi Stok</h2>
            <p class="text-sm text-text-secondary mb-3">Stok saat ini: <strong>{{ props.item.jumlah }}</strong></p>

            <div v-if="props.item.mutations?.length" class="space-y-2 mb-4">
                <div v-for="m in props.item.mutations" :key="m.id"
                    class="text-sm flex justify-between border-b border-border/50 pb-2">
                    <div>
                        <Tag :value="m.tipe" :severity="m.tipe === 'masuk' ? 'success' : 'danger'" />
                        {{ m.jumlah }} — {{ m.keterangan || '-' }}
                    </div>
                    <div class="text-text-secondary">{{ m.user?.name }} &middot; {{ m.created_at }}</div>
                </div>
            </div>
            <p v-else class="text-sm text-text-secondary mb-4">Belum ada mutasi.</p>
        </div>
    </div>
</template>
