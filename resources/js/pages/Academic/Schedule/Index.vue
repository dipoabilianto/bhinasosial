<script setup>
import { ref, computed, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Select from 'primevue/select';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Dialog from 'primevue/dialog';
import { useConfirm } from 'primevue/useconfirm';
import { useToast } from '@/composables/useToast';
import { useAuth } from '@/composables/useAuth';

defineOptions({ layout: DashboardLayout });

const page = usePage();
const { can } = useAuth();
const authUser = page.props.auth?.user;
const isSuperUser = computed(() => authUser?.verification_enabled === true || can('keylock.bypass'));

const isViewOnlyFromUrl = computed(() => {
    const params = new URLSearchParams(page.url.split('?')[1] || '');
    return params.get('view') === '1';
});

const pageOverrides = computed(() => page.props.page_overrides || []);
const isGloballyUnlocked = computed(() => pageOverrides.value.includes('jadwal'));

const isEffectivelyLocked = computed(() => {
    if (isSuperUser.value) return !isGloballyUnlocked.value;
    return isViewOnlyFromUrl.value;
});

const toggleLock = async () => {
    try {
        const res = await fetch('/api/page-override/jadwal/toggle', {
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

const props = defineProps({
    subjects: Array,
    teachers_with_subjects: Array,
    rooms: Array,
    semesters: Array,
    grade_levels: Array,
    departments: Array,
});

const confirm = useConfirm();
const { showSuccess, showError } = useToast();

const selectedGradeLevel = ref(null);
const selectedDepartment = ref(null);
const selectedSemester = ref(null);

const gridStudyGroups = ref([]);
const gridSchedules = ref({});
const gridSchoolDays = ref([]);
const gridLessonHours = ref([]);
const gridLoading = ref(false);

const showModal = ref(false);
const modalDay = ref(null);
const modalHour = ref(null);
const modalStudyGroup = ref(null);
const modalForm = ref({ subject_id: null, teacher_id: null, room_id: null });
const submitting = ref(false);

const gridScheduleMap = computed(() => {
    const map = {};
    for (const key of Object.keys(gridSchedules.value)) {
        const [sgId, dayId, hourId] = key.split(':');
        if (!map[sgId]) map[sgId] = {};
        if (!map[sgId][dayId]) map[sgId][dayId] = {};
        map[sgId][dayId][hourId] = gridSchedules.value[key];
    }
    return map;
});

const teacherOptions = computed(() => {
    if (!modalForm.value.subject_id || !props.teachers_with_subjects) return [];
    return props.teachers_with_subjects.filter(t =>
        t.subjects?.some(s => s.id === modalForm.value.subject_id)
    );
});

const getGridSchedule = (sgId, dayId, hourId) => {
    return gridScheduleMap.value[sgId]?.[dayId]?.[hourId] || null;
};

const hasFilter = computed(() => (selectedGradeLevel.value || selectedDepartment.value) && selectedSemester.value);

const fetchGrid = async () => {
    gridLoading.value = true;
    try {
        const params = new URLSearchParams();
        if (selectedGradeLevel.value) params.append('grade_level_id', selectedGradeLevel.value);
        if (selectedDepartment.value) params.append('department_id', selectedDepartment.value);
        if (selectedSemester.value) params.append('semester_id', selectedSemester.value);
        const academicYearId = localStorage.getItem('academic_year_id');
        if (academicYearId) params.append('academic_year_id', academicYearId);
        const res = await fetch(`/schedules/grid?${params}`);
        const data = await res.json();
        gridStudyGroups.value = data.study_groups || [];
        gridSchedules.value = data.schedules || {};
        gridSchoolDays.value = data.school_days || [];
        gridLessonHours.value = data.lesson_hours || [];
    } catch {
        showError('Gagal memuat jadwal');
    } finally {
        gridLoading.value = false;
    }
};

const openAdd = (sgId, dayId, hourId) => {
    modalStudyGroup.value = sgId;
    modalDay.value = dayId;
    modalHour.value = hourId;
    modalForm.value = { subject_id: null, teacher_id: null, room_id: null };
    showModal.value = true;
};

const submitAdd = () => {
    if (!modalForm.value.subject_id || !modalForm.value.teacher_id || !modalForm.value.room_id) {
        showError('Semua field harus diisi');
        return;
    }
    submitting.value = true;
    router.post('/schedules', {
        study_group_id: modalStudyGroup.value,
        school_day_id: modalDay.value,
        lesson_hour_id: modalHour.value,
        semester_id: selectedSemester.value,
        academic_year_id: localStorage.getItem('academic_year_id'),
        subject_id: modalForm.value.subject_id,
        teacher_id: modalForm.value.teacher_id,
        room_id: modalForm.value.room_id,
    }, {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            showModal.value = false;
            fetchGrid();
            showSuccess('Jadwal berhasil ditambahkan');
            submitting.value = false;
        },
        onError: (errors) => {
            const msgs = Object.values(errors).join(', ');
            showError(msgs || 'Gagal menambahkan jadwal');
            submitting.value = false;
        },
    });
};

const openEdit = (schedule) => {
    confirm.require({
        message: `Edit atau hapus jadwal ${schedule.subject.nama}?`,
        header: `${schedule.subject.nama} - ${schedule.teacher.nama_lengkap}`,
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Hapus',
        acceptLabel: 'Edit',
        acceptClass: 'p-button-info',
        rejectClass: 'p-button-danger',
        accept: () => router.get(`/schedules/${schedule.id}/edit`),
        reject: () => {
            confirm.require({
                message: 'Yakin hapus jadwal ini?',
                header: 'Konfirmasi Hapus',
                icon: 'pi pi-exclamation-triangle',
                rejectLabel: 'Batal',
                acceptLabel: 'Ya, Hapus',
                acceptClass: 'p-button-danger',
                accept: () => {
                    router.delete(`/schedules/${schedule.id}`, {
                        preserveState: true,
                        preserveScroll: true,
                        onSuccess: () => {
                            fetchGrid();
                            showSuccess('Jadwal berhasil dihapus');
                        },
                    });
                },
            });
        },
    });
};

const handleGridCellClick = (sgId, dayId, hourId, hour) => {
    if (isEffectivelyLocked.value || hour.is_break) return;
    const s = getGridSchedule(sgId, dayId, hourId);
    if (s) {
        openEdit(s);
    } else {
        openAdd(sgId, dayId, hourId);
    }
};

watch(selectedSemester, () => {
    if (hasFilter.value) fetchGrid();
});
watch([selectedGradeLevel, selectedDepartment], () => {
    if (hasFilter.value) fetchGrid();
});
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Jadwal Pelajaran</h1>
            <Button v-if="isSuperUser" :icon="isGloballyUnlocked ? 'pi pi-unlock' : 'pi pi-lock'"
                :label="isGloballyUnlocked ? 'Unlocked' : 'Locked'" severity="warn" outlined size="small"
                @click="toggleLock" />
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <Select v-model="selectedGradeLevel" :options="grade_levels" option-value="id" option-label="tingkat"
                placeholder="Pilih Tingkat Kelas" class="w-48" :showClear="true" />
            <Select v-model="selectedDepartment" :options="departments" option-value="id" option-label="nama"
                placeholder="Pilih Jurusan" class="w-48" :showClear="true" />
            <Select v-model="selectedSemester" :options="semesters" option-value="id"
                placeholder="Pilih Semester" class="w-64">
                <template #value="slotProps">
                    <span v-if="slotProps.value">
                        {{ semesters.find(s => s.id === slotProps.value)?.nama }}
                        - {{ semesters.find(s => s.id === slotProps.value)?.academic_year?.nama }}
                    </span>
                    <span v-else class="text-muted-color">Pilih Semester</span>
                </template>
                <template #option="slotProps">
                    {{ slotProps.option.nama }} - {{ slotProps.option.academic_year?.nama }}
                </template>
            </Select>
        </div>

        <div v-if="isEffectivelyLocked" class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-2 text-sm text-blue-700 flex items-center gap-2">
            <i class="pi pi-eye"></i>
            <span>Mode <strong>Lihat Saja</strong> — tidak bisa menambah/mengubah jadwal</span>
        </div>

        <div v-if="!hasFilter" class="text-center text-muted-color py-16 select-none">
            Pilih semester, serta tingkat kelas atau jurusan untuk menampilkan jadwal
        </div>

        <div v-else-if="gridLoading" class="text-center text-muted-color py-16">
            <i class="pi pi-spin pi-spinner mr-2" />Memuat jadwal...
        </div>

        <div v-else-if="!gridStudyGroups.length" class="text-center text-muted-color py-16 select-none">
            Tidak ada rombel sesuai filter
        </div>

        <div v-else class="overflow-x-auto rounded-lg border border-surface">
            <table class="border-collapse w-max">
                <thead>
                    <tr class="bg-surface-emphasis/40">
                        <th class="border-r border-b border-surface px-3 py-2 text-left text-sm font-semibold w-28">
                            Hari
                        </th>
                        <th class="border-r border-b border-surface px-3 py-2 text-center text-sm font-semibold w-16">
                            Jam Ke
                        </th>
                        <th class="border-r border-b border-surface px-3 py-2 text-center text-sm font-semibold min-w-[120px]">
                            Waktu
                        </th>
                        <th v-for="sg in gridStudyGroups" :key="sg.id"
                            class="border-b border-r border-surface px-3 py-2 text-center text-sm font-semibold min-w-[140px]">
                            <div v-if="sg.school_class?.grade_level" class="text-xs text-muted-color font-normal">
                                Kelas {{ sg.school_class.grade_level.tingkat }}
                            </div>
                            {{ sg.nama }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <template v-for="day in gridSchoolDays" :key="day.id">
                        <tr v-for="(hour, hIdx) in gridLessonHours" :key="`${day.id}-${hour.id}`"
                            :class="hour.is_break ? 'bg-surface-hover/40' : 'hover:bg-surface-hover/20'">
                            <td v-if="hIdx === 0" class="border-r border-b border-surface px-3 py-1 text-xs font-semibold align-top select-none bg-surface-emphasis/30"
                                :rowspan="gridLessonHours.length">
                                {{ day.hari }}
                            </td>
                            <td class="border-r border-b border-surface px-3 py-1 text-xs text-center select-none"
                                :class="hour.is_break ? 'bg-surface-hover/40' : 'bg-surface-emphasis/20'">
                                {{ hour.jam_ke }}
                            </td>
                            <td class="border-r border-b border-surface px-3 py-1 text-xs leading-tight select-none"
                                :class="hour.is_break ? 'bg-surface-hover/40' : ''">
                                {{ hour.waktu_mulai }} - {{ hour.waktu_selesai }}
                            </td>
                            <td v-for="sg in gridStudyGroups" :key="sg.id"
                                class="border-r border-b border-surface px-2 py-1 align-top"
                                :class="{
                                    'bg-surface-hover/40 cursor-default': hour.is_break || isEffectivelyLocked,
                                    'hover:bg-primary/5 cursor-pointer': !hour.is_break && !getGridSchedule(sg.id, day.id, hour.id) && !isEffectivelyLocked,
                                    'bg-primary/5 hover:bg-primary/10 cursor-pointer': !!getGridSchedule(sg.id, day.id, hour.id) && !isEffectivelyLocked,
                                    'bg-primary/5': !!getGridSchedule(sg.id, day.id, hour.id) && isEffectivelyLocked,
                                }"
                                @click="handleGridCellClick(sg.id, day.id, hour.id, hour)">
                                <div v-if="hour.is_break" class="text-center text-xs text-muted-color/60 italic py-4 select-none">
                                    Istirahat
                                </div>
                                <div v-else-if="getGridSchedule(sg.id, day.id, hour.id)" class="text-xs leading-snug p-1">
                                    <div class="font-semibold">{{ getGridSchedule(sg.id, day.id, hour.id).subject.nama }}</div>
                                    <div class="text-muted-color truncate">{{ getGridSchedule(sg.id, day.id, hour.id).teacher.nama_lengkap }}</div>
                                    <div class="text-muted-color/60 truncate">{{ getGridSchedule(sg.id, day.id, hour.id).room.nama }}</div>
                                </div>
                                <div v-else-if="!isEffectivelyLocked" class="flex items-center justify-center h-full min-h-[52px] text-muted-color/30 select-none text-lg">
                                    +
                                </div>
                                <div v-else class="flex items-center justify-center h-full min-h-[52px] select-none text-lg">
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <Dialog v-model:visible="showModal"
            header="Tambah Jadwal"
            :modal="true" class="w-96">
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Hari</label>
                    <InputText :value="gridSchoolDays.find(d => d.id === modalDay)?.hari || '-'" disabled class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jam</label>
                    <InputText :value="gridLessonHours.find(h => h.id === modalHour)?.jam_ke + '. ' + (gridLessonHours.find(h => h.id === modalHour)?.waktu_mulai || '') + ' - ' + (gridLessonHours.find(h => h.id === modalHour)?.waktu_selesai || '') || '-'" disabled class="w-full" />
                </div>
                <div v-if="modalStudyGroup">
                    <label class="block text-sm font-medium mb-1">Rombel</label>
                    <InputText :value="gridStudyGroups.find(sg => sg.id === modalStudyGroup)?.nama || '-'" disabled class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">
                        Mata Pelajaran <span class="text-red-500">*</span>
                    </label>
                    <Select v-model="modalForm.subject_id" :options="subjects" option-value="id" option-label="nama"
                        class="w-full" placeholder="Pilih mapel" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">
                        Guru <span class="text-red-500">*</span>
                    </label>
                    <Select v-model="modalForm.teacher_id" :options="teacherOptions" option-value="id" option-label="nama_lengkap"
                        class="w-full" placeholder="Pilih guru" />
                    <small v-if="modalForm.subject_id && !teacherOptions.length" class="text-yellow-600">
                        Tidak ada guru yang mengampu mapel ini
                    </small>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">
                        Ruangan <span class="text-red-500">*</span>
                    </label>
                    <Select v-model="modalForm.room_id" :options="rooms" option-value="id" option-label="nama"
                        class="w-full" placeholder="Pilih ruangan" />
                </div>
            </div>
            <template #footer>
                <Button label="Batal" severity="secondary" @click="showModal = false" :disabled="submitting" />
                <Button label="Simpan" @click="submitAdd" :loading="submitting" />
            </template>
        </Dialog>
    </div>
</template>
