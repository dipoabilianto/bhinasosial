<script setup>
import { useForm, router, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Select from 'primevue/select';
import { useConfirm } from 'primevue/useconfirm';
import { ref, watch, reactive, computed } from 'vue';
import { useToast } from '@/composables/useToast';
import { useAuth } from '@/composables/useAuth';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    study_groups: Object,
    academic_years: { type: Array, default: () => [] },
    school_classes: { type: Array, default: () => [] },
    teachers: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
});

const confirm = useConfirm();
const { showError } = useToast();

const page = usePage();
const { can } = useAuth();
const authUser = page.props.auth?.user;
const isSuperUser = computed(() => authUser?.verification_enabled === true || can('keylock.bypass'));

const isViewOnlyFromUrl = computed(() => {
    const params = new URLSearchParams(page.url.split('?')[1] || '');
    return params.get('view') === '1';
});

const pageOverrides = computed(() => page.props.page_overrides || []);
const isGloballyUnlocked = computed(() => pageOverrides.value.includes('rombel'));

const isEffectivelyLocked = computed(() => {
    if (isSuperUser.value) return !isGloballyUnlocked.value;
    return isViewOnlyFromUrl.value;
});

const toggleLock = async () => {
    try {
        const res = await fetch('/api/page-override/rombel/toggle', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': page.props.csrf_token, 'Content-Type': 'application/json' },
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message);
        router.reload({ only: ['page_overrides'] });
    } catch (e) {
        showError(e.message || 'Gagal toggle lock');
    }
};

const search = ref(props?.filters?.search ?? '');

const onSearch = () => {
    router.get('/study-groups', {
        search: search.value,
    }, { preserveState: true });
};

const goToPage = (page) => {
    router.get('/study-groups', {
        search: search.value,
        page,
    }, { preserveState: true });
};

const form = useForm({
    academic_year_id: null,
    school_class_id: null,
    teacher_id: null,
    kapasitas: 36,
});

const shake = reactive({});

watch(() => form.errors, (errors) => {
    const values = Object.values(errors).filter(Boolean);
    if (values.length) showError(values[0]);
    for (const key of Object.keys(errors)) {
        if (errors[key]) shake[key] = true;
    }
}, { deep: true });

const onAnimEnd = (field) => { shake[field] = false; };

const destroy = (id) => {
    confirm.require({
        message: 'Hapus rombongan belajar ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/study-groups/${id}`),
    });
};

const submit = () => {
    form.post('/study-groups', {
        preserveState: true,
        onSuccess: () => {
            form.reset();
            form.kapasitas = 36;
        },
    });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Rombongan Belajar</h1>
            <Button v-if="isSuperUser" :icon="isGloballyUnlocked ? 'pi pi-unlock' : 'pi pi-lock'"
                :label="isGloballyUnlocked ? 'Unlocked' : 'Locked'" severity="warn" outlined size="small"
                @click="toggleLock" />
        </div>

        <div v-if="isEffectivelyLocked" class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-2 text-sm text-blue-700 flex items-center gap-2">
            <i class="pi pi-eye-slash"></i> Mode Lihat Saja — tidak dapat menambah/mengubah data
        </div>

        <form v-if="!isEffectivelyLocked" @submit.prevent="submit" class="bg-surface-card rounded-xl border border-border p-4">
            <div class="flex items-end gap-4 flex-wrap">
                <div class="min-w-36">
                    <label class="block text-sm font-medium mb-1">Tahun Ajaran *</label>
                    <Select v-model="form.academic_year_id" :options="academic_years" option-value="id" option-label="nama" class="w-full" placeholder="Pilih tahun ajaran" :invalid="!!form.errors.academic_year_id" :class="{ 'animate-shake': shake.academic_year_id }" @animationend="onAnimEnd('academic_year_id')" />
                </div>
                <div class="min-w-48">
                    <label class="block text-sm font-medium mb-1">Kelas *</label>
                    <Select v-model="form.school_class_id" :options="school_classes" option-value="id" class="w-full" placeholder="Pilih kelas" :invalid="!!form.errors.school_class_id" :class="{ 'animate-shake': shake.school_class_id }" @animationend="onAnimEnd('school_class_id')">
                        <template #value="slotProps">
                            <span v-if="slotProps.value">
                                {{ school_classes.find(c => c.id === slotProps.value)?.nama }}
                                ({{ school_classes.find(c => c.id === slotProps.value)?.grade_level?.tingkat }})
                            </span>
                            <span v-else class="text-muted-color">Pilih kelas</span>
                        </template>
                        <template #option="slotProps">
                            {{ slotProps.option.nama }} ({{ slotProps.option.grade_level?.tingkat }})
                        </template>
                    </Select>
                </div>
                <div class="min-w-48">
                    <label class="block text-sm font-medium mb-1">Wali Kelas</label>
                    <Select v-model="form.teacher_id" :options="teachers" option-value="id" option-label="nama_lengkap" class="w-full" placeholder="Pilih wali kelas (opsional)" :show-clear="true" :invalid="!!form.errors.teacher_id" :class="{ 'animate-shake': shake.teacher_id }" @animationend="onAnimEnd('teacher_id')" />
                </div>
                <div class="min-w-24">
                    <label class="block text-sm font-medium mb-1">Kapasitas</label>
                    <InputNumber v-model="form.kapasitas" class="w-full" :min="1" :max="100" :invalid="!!form.errors.kapasitas" :class="{ 'animate-shake': shake.kapasitas }" @animationend="onAnimEnd('kapasitas')" />
                </div>
                <Button type="submit" label="Simpan" icon="pi pi-check" :loading="form.processing" />
            </div>
        </form>

        <div class="flex items-center gap-2 flex-wrap">
            <InputText v-model="search" placeholder="Cari nama rombel..." @keyup.enter="onSearch" />
            <Button icon="pi pi-search" severity="secondary" @click="onSearch" />
        </div>

        <BaseTable :empty="!study_groups?.data?.length">
            <DataTable :value="study_groups?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (study_groups?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="academic_year.nama" header="Tahun Ajaran" />
                <Column field="nama" header="Nama Rombel" />
                <Column field="wali_kelas.nama_lengkap" header="Wali Kelas" />
                <Column header="Jml Siswa">
                    <template #body="{ data }">
                        {{ data.class_assignments_count }} / {{ data.kapasitas }}
                    </template>
                </Column>
                <Column v-if="!isEffectivelyLocked" header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                            @click="router.get(`/study-groups/${data.id}/edit`)" />
                        <Button icon="pi pi-trash" severity="danger" outlined size="small" class="ml-1"
                            @click="destroy(data.id)" />
                    </template>
                </Column>
            </DataTable>
        </BaseTable>

        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="study_groups?.data?.length">
            <span v-if="study_groups?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="goToPage((study_groups?.current_page ?? 1) - 1)">&lt;&lt; Sebelumnya</span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>
            <span class="text-muted-color select-none">{{ study_groups?.current_page ?? 1 }} / {{ study_groups?.last_page ?? 1 }}</span>
            <span v-if="study_groups?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="goToPage((study_groups?.current_page ?? 1) + 1)">Berikutnya &gt;&gt;</span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
