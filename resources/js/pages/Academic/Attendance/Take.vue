<script setup>
import { router, usePage } from '@inertiajs/vue3';
import { ref, reactive, computed } from 'vue';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import BaseTable from '@/components/ui/BaseTable.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import Select from 'primevue/select';
import InputText from 'primevue/inputtext';
import { useToast } from '@/composables/useToast';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    studyGroups: { type: Array, default: () => [] },
    students: { type: Array, default: () => [] },
    schedules: { type: Array, default: () => [] },
    attendances: { type: Array, default: () => [] },
    tanggal: { type: String, default: '' },
    studyGroupId: { type: Number, default: null },
    schoolDayName: { type: String, default: null },
    isTeacher: { type: Boolean, default: false },
});

const { showSuccess, showError } = useToast();
const page = usePage();

const selectedDate = ref(props.tanggal || new Date().toISOString().split('T')[0]);
const selectedGroup = ref(props.studyGroupId);
const selectedSchedule = ref(null);
const saving = ref(false);
const searchQuery = ref('');

const statusItems = [
    { key: 'hadir', label: 'H', title: 'Hadir' },
    { key: 'izin', label: 'I', title: 'Izin' },
    { key: 'sakit', label: 'S', title: 'Sakit' },
    { key: 'alpha', label: 'A', title: 'Alpha' },
];

const statusColor = {
    hadir: 'text-green-600 border-green-500 bg-green-50',
    izin: 'text-yellow-600 border-yellow-500 bg-yellow-50',
    sakit: 'text-blue-600 border-blue-500 bg-blue-50',
    alpha: 'text-red-600 border-red-500 bg-red-50',
};

const now = () => {
    const d = new Date();
    return String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
};

const attMap = {};
for (const a of props.attendances) {
    attMap[a.student_id] = a;
}

const attData = reactive({});
for (const s of props.students) {
    const existing = attMap[s.id];
    attData[s.id] = reactive({
        status: existing?.status || 'hadir',
        jam_masuk: existing?.jam_masuk ? existing.jam_masuk.substring(0, 5) : '',
        jam_keluar: existing?.jam_keluar ? existing.jam_keluar.substring(0, 5) : '',
        keterangan: existing?.keterangan || '',
    });
}

const filteredStudents = computed(() => {
    if (!searchQuery.value) return props.students;
    const q = searchQuery.value.toLowerCase();
    return props.students.filter(s =>
        s.nama_lengkap?.toLowerCase().includes(q) ||
        s.nis?.toLowerCase().includes(q) ||
        s.nisn?.toLowerCase().includes(q)
    );
});

const summary = computed(() => {
    const counts = { hadir: 0, sakit: 0, izin: 0, alpha: 0, sudah_pulang: 0 };
    for (const s of props.students) {
        const d = attData[s.id];
        if (d) {
            counts[d.status] = (counts[d.status] || 0) + 1;
            if (d.jam_keluar) counts.sudah_pulang++;
        }
    }
    return counts;
});

const setStatus = (studentId, status) => {
    const d = attData[studentId];
    if (!d) return;
    d.status = status;
    if (status === 'hadir' && !d.jam_masuk) {
        d.jam_masuk = now();
    }
};

const markAllHadir = () => {
    const t = now();
    for (const s of props.students) {
        const d = attData[s.id];
        if (d) {
            d.status = 'hadir';
            if (!d.jam_masuk) d.jam_masuk = t;
            d.keterangan = '';
        }
    }
};

const pulang = (studentId) => {
    const d = attData[studentId];
    if (!d) return;
    d.jam_keluar = now();
};

const pulangSemua = () => {
    const t = now();
    for (const s of props.students) {
        const d = attData[s.id];
        if (d && d.status === 'hadir') {
            d.jam_keluar = t;
        }
    }
};

const submit = async () => {
    saving.value = true;
    try {
        const dataList = props.students.map(s => {
            const d = attData[s.id];
            return d ? {
                student_id: s.id,
                status: d.status,
                jam_masuk: d.jam_masuk || null,
                jam_keluar: d.jam_keluar || null,
                keterangan: d.keterangan || null,
            } : null;
        }).filter(Boolean);

        const res = await fetch('/academic/attendances/take', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': page.props.csrf_token,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                tanggal: selectedDate.value,
                schedule_id: selectedSchedule.value || null,
                study_group_id: selectedGroup.value,
                data: dataList,
            }),
        });

        const result = await res.json();

        if (!res.ok) {
            throw new Error(result.message || result.error || 'Gagal menyimpan absensi');
        }

        showSuccess('Absensi berhasil disimpan.');
        router.reload({ only: ['attendances'] });
    } catch (e) {
        showError(e.message || 'Gagal menyimpan absensi');
    } finally {
        saving.value = false;
    }
};

const applyFilters = () => {
    const params = { tanggal: selectedDate.value };
    if (selectedGroup.value) params.study_group_id = selectedGroup.value;
    router.get('/academic/attendances/take', params, { preserveState: false });
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Absensi Harian</h1>
                <p class="text-sm text-text-secondary mt-1" v-if="schoolDayName && tanggal">
                    {{ new Date(tanggal + 'T00:00:00').toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}
                    — {{ schoolDayName }}
                </p>
            </div>
            <Button label="Riwayat Absensi" icon="pi pi-list" severity="secondary" outlined
                @click="router.get('/academic/attendances')" />
        </div>

        <div class="bg-surface-card rounded-xl border border-border p-4 flex items-end gap-4 flex-wrap">
            <div class="min-w-40">
                <label class="block text-sm font-medium mb-1">Tanggal</label>
                <InputText type="date" v-model="selectedDate" class="w-full" />
            </div>
            <div class="min-w-56">
                <label class="block text-sm font-medium mb-1">Rombel</label>
                <Select v-model="selectedGroup" :options="studyGroups" option-value="id" option-label="nama"
                    placeholder="Pilih rombel" class="w-full" @change="applyFilters" />
            </div>
            <div class="min-w-64">
                <label class="block text-sm font-medium mb-1">
                    Jadwal
                    <span class="text-xs text-muted-color ml-1">(opsional)</span>
                </label>
                <Select v-model="selectedSchedule" :options="schedules" option-value="id" option-label="label"
                    placeholder="Absen harian (tanpa mapel)" :show-clear="true" class="w-full" />
            </div>
            <Button label="Terapkan" icon="pi pi-refresh" severity="secondary" @click="applyFilters" />
        </div>

        <div v-if="students.length === 0" class="text-center py-16 text-muted-color">
            <i class="pi pi-users text-5xl mb-3 block"></i>
            <p class="text-lg">Pilih rombel untuk memulai absensi</p>
        </div>

        <template v-if="students.length > 0">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-medium">{{ students.length }} siswa</span>
                    <span class="text-xs text-muted-color">|</span>
                    <span class="text-xs text-muted-color">
                        {{ summary.hadir }} Hadir &middot; {{ summary.sakit }} Sakit &middot;
                        {{ summary.izin }} Izin &middot; {{ summary.alpha }} Alpha
                        <span v-if="summary.sudah_pulang > 0">
                            &middot; {{ summary.sudah_pulang }} Pulang
                        </span>
                    </span>
                    <span class="text-xs text-muted-color">|</span>
                    <InputText v-model="searchQuery" placeholder="Cari nama/NIS..." class="w-48" size="small" />
                </div>
                <div class="flex items-center gap-2">
                    <Button label="Semua Hadir" icon="pi pi-check" severity="info" outlined size="small"
                        @click="markAllHadir" />
                    <Button label="Pulang Semua" icon="pi pi-arrow-right" severity="warn" outlined size="small"
                        @click="pulangSemua" />
                    <Button label="Simpan Absensi" icon="pi pi-save" :loading="saving" @click="submit" />
                </div>
            </div>

            <BaseTable :empty="filteredStudents.length === 0">
                <DataTable :value="filteredStudents" striped-rows>
                    <Column header="No" style="width: 45px">
                        <template #body="{ index }">
                            {{ index + 1 }}
                        </template>
                    </Column>
                    <Column field="nis" header="NIS" style="width: 90px" />
                    <Column header="Nama">
                        <template #body="{ data }">
                            <span class="font-medium">{{ data.nama_lengkap }}</span>
                        </template>
                    </Column>
                    <Column header="Status" style="width: 180px">
                        <template #body="{ data }">
                            <div class="flex gap-1">
                                <button v-for="item in statusItems" :key="item.key"
                                    @click="setStatus(data.id, item.key)"
                                    class="w-8 h-8 rounded-md border text-sm font-bold cursor-pointer transition-colors"
                                    :class="attData[data.id]?.status === item.key
                                        ? statusColor[item.key] + ' border-2'
                                        : 'text-muted-color border-border hover:border-muted-color'"
                                    :title="item.title"
                                    type="button">
                                    {{ item.label }}
                                </button>
                            </div>
                        </template>
                    </Column>
                    <Column header="Jam Masuk" style="width: 100px">
                        <template #body="{ data }">
                            <InputText type="time" v-model="attData[data.id].jam_masuk" class="w-full" size="small" />
                        </template>
                    </Column>
                    <Column header="Pulang" style="width: 100px">
                        <template #body="{ data }">
                            <template v-if="attData[data.id]?.jam_keluar">
                                <span class="text-sm font-medium">{{ attData[data.id].jam_keluar }}</span>
                            </template>
                            <template v-else>
                                <Button label="Pulang" icon="pi pi-arrow-right" severity="warn" text size="small"
                                    @click="pulang(data.id)" />
                            </template>
                        </template>
                    </Column>
                    <Column header="Ket" style="width: 140px">
                        <template #body="{ data }">
                            <InputText v-model="attData[data.id].keterangan" placeholder="Opsional" class="w-full" size="small" />
                        </template>
                    </Column>
                </DataTable>
            </BaseTable>

            <div class="flex items-center justify-between pt-1">
                <span class="text-sm text-muted-color">
                    {{ summary.hadir }} Hadir &middot; {{ summary.sakit }} Sakit &middot;
                    {{ summary.izin }} Izin &middot; {{ summary.alpha }} Alpha
                    <span v-if="summary.sudah_pulang > 0">
                        &middot; {{ summary.sudah_pulang }} Pulang
                    </span>
                </span>
                <Button label="Simpan Absensi" icon="pi pi-save" :loading="saving" @click="submit" />
            </div>
        </template>
    </div>
</template>
