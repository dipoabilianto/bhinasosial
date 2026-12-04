<script setup>
import { router, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import { useConfirm } from 'primevue/useconfirm';
import { reactive, computed } from 'vue';
import { useToast } from '@/composables/useToast';
import { useAuth } from '@/composables/useAuth';
defineOptions({ layout: DashboardLayout });

const props = defineProps({
    assignments: Object,
    filters: Object,
    study_groups: Array,
    academic_years: Array,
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
const isGloballyUnlocked = computed(() => pageOverrides.value.includes('penempatan_siswa'));

const isEffectivelyLocked = computed(() => {
    if (isSuperUser.value) return !isGloballyUnlocked.value;
    return isViewOnlyFromUrl.value;
});

const toggleLock = async () => {
    try {
        const res = await fetch('/api/page-override/penempatan_siswa/toggle', {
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

const filterState = reactive({
    search: props.filters?.search || '',
    study_group_id: props.filters?.study_group_id || null,
});

const applyFilters = () => {
    router.get('/class-assignments', filterState, { preserveState: true });
};

const destroy = (id) => {
    confirm.require({
        message: 'Hapus penempatan siswa ini?',
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        acceptClass: 'p-button-danger',
        accept: () => router.delete(`/class-assignments/${id}`),
    });
};

const goToPage = (page) => {
    router.get('/class-assignments', {
        ...filterState,
        page,
    }, { preserveState: true });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Penempatan Siswa</h1>
            <div class="flex items-center gap-2">
                <Button v-if="!isEffectivelyLocked" label="Atur Rombel" icon="pi pi-users" severity="info"
                    @click="router.get('/class-assignments/manage')" />
                <Button v-if="isSuperUser" :icon="isGloballyUnlocked ? 'pi pi-unlock' : 'pi pi-lock'"
                    :label="isGloballyUnlocked ? 'Unlocked' : 'Locked'" severity="warn" outlined size="small"
                    @click="toggleLock" />
            </div>
        </div>

        <div v-if="isEffectivelyLocked" class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-2 text-sm text-blue-700 flex items-center gap-2 mb-2">
            <i class="pi pi-eye-slash"></i> Mode Lihat Saja — tidak dapat menambah/mengubah data
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <Select v-model="filterState.study_group_id" :options="study_groups"
                option-value="id" option-label="nama" placeholder="Pilih Rombel"
                show-clear class="w-48" @change="applyFilters" />
            <InputText v-model="filterState.search" placeholder="Cari nama/NIS..."
                @keyup.enter="applyFilters" />
            <Button icon="pi pi-search" severity="secondary" @click="applyFilters" />
        </div>

        <BaseTable :empty="!assignments?.data?.length">
            <DataTable :value="assignments?.data || []" striped-rows>
                <Column header="No" style="width: 60px">
                    <template #body="{ index }">
                        {{ (assignments?.from ?? 0) + index }}
                    </template>
                </Column>
                <Column field="student.nis" header="NIS" />
                <Column field="student.nama_lengkap" header="Nama Siswa" />
                <Column header="Rombel">
                    <template #body="{ data }">
                        {{ data.study_group?.nama }}
                        <span class="font-bold">
                            ({{ data.study_group?.academic_year?.nama }})
                        </span>
                    </template>
                </Column>
                <Column field="tanggal_masuk" header="Tgl Masuk" />
                <Column v-if="!isEffectivelyLocked" header="Aksi" style="width: 120px">
                    <template #body="{ data }">
                        <div class="flex gap-1">
                            <Button icon="pi pi-pencil" severity="secondary" outlined size="small"
                                @click="router.get(`/class-assignments/${data.id}/edit`)" />
                            <Button icon="pi pi-trash" severity="danger" outlined size="small"
                                @click="destroy(data.id)" />
                        </div>
                    </template>
                </Column>
            </DataTable>
        </BaseTable>

        <div class="flex items-center justify-center gap-x-4 text-sm px-2 py-1" v-if="assignments?.data?.length">
            <span v-if="assignments?.prev_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="goToPage((assignments?.current_page ?? 1) - 1)">
                &lt;&lt; Sebelumnya
            </span>
            <span v-else class="text-muted-color select-none">&lt;&lt; Sebelumnya</span>

            <span class="text-muted-color select-none">{{ assignments?.current_page ?? 1 }} / {{ assignments?.last_page ?? 1 }}</span>

            <span v-if="assignments?.next_page_url" class="cursor-pointer text-primary hover:underline select-none"
                @click="goToPage((assignments?.current_page ?? 1) + 1)">
                Berikutnya &gt;&gt;
            </span>
            <span v-else class="text-muted-color select-none">Berikutnya &gt;&gt;</span>
        </div>
    </div>
</template>
