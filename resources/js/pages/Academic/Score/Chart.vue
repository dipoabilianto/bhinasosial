<script setup>
import { ref, watch, computed, defineAsyncComponent } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';

const StudentScoreLineChart = defineAsyncComponent(() =>
    import('@/Components/Charts/StudentScoreLineChart.vue')
);
const ScoreDonutChart = defineAsyncComponent(() =>
    import('@/Components/Charts/ScoreDonutChart.vue')
);

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    studyGroups: { type: Array, required: true },
    semesters: { type: Array, required: true },
});

const selectedGroup = ref('');
const selectedStudent = ref('');
const selectedSemester = ref('');
const loading = ref(false);
const students = ref([]);
const chartData = ref(null);

const currentStudent = computed(() => students.value.find(s => s.id === Number(selectedStudent.value)));

watch(selectedGroup, async (val) => {
    selectedStudent.value = '';
    chartData.value = null;
    if (!val) {
        students.value = [];
        return;
    }
    try {
        const res = await fetch(`/academic/scores/chart/students-by-group?study_group_id=${val}`);
        students.value = await res.json();
    } catch {
        students.value = [];
    }
});

watch([selectedStudent, selectedSemester], async () => {
    if (!selectedStudent.value || !selectedSemester.value) {
        chartData.value = null;
        return;
    }
    loading.value = true;
    try {
        const res = await fetch(`/academic/scores/chart/student?student_id=${selectedStudent.value}&semester_id=${selectedSemester.value}`);
        chartData.value = await res.json();
    } catch {
        chartData.value = null;
    } finally {
        loading.value = false;
    }
}, { immediate: false });

const defaultKkm = computed(() => {
    if (!chartData.value?.subjects?.length) return 75;
    return chartData.value.subjects[0].kkm || 75;
});
</script>

<template>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-color">Grafik Nilai</h1>
                <p class="text-sm text-muted-color mt-1">Visualisasi capaian nilai per siswa</p>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-surface-card rounded-2xl shadow-sm ring-1 ring-black/5 dark:ring-white/5 p-5">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-color mb-1.5">Rombel</label>
                    <select v-model="selectedGroup"
                        class="w-full rounded-xl border-border bg-surface-card px-3.5 py-2.5 text-sm text-color focus:border-primary focus:ring-2 focus:ring-primary/20 transition-shadow duration-200">
                        <option value="">Pilih Rombel</option>
                        <option v-for="sg in studyGroups" :key="sg.id" :value="sg.id">{{ sg.nama }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-color mb-1.5">Siswa</label>
                    <select v-model="selectedStudent"
                        :disabled="!selectedGroup || !students.length"
                        class="w-full rounded-xl border-border bg-surface-card px-3.5 py-2.5 text-sm text-color focus:border-primary focus:ring-2 focus:ring-primary/20 transition-shadow duration-200 disabled:opacity-50">
                        <option value="">Pilih Siswa</option>
                        <option v-for="s in students" :key="s.id" :value="s.id">{{ s.nama_lengkap }} ({{ s.nis }})</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-color mb-1.5">Semester</label>
                    <select v-model="selectedSemester"
                        class="w-full rounded-xl border-border bg-surface-card px-3.5 py-2.5 text-sm text-color focus:border-primary focus:ring-2 focus:ring-primary/20 transition-shadow duration-200">
                        <option value="">Pilih Semester</option>
                        <option v-for="s in semesters" :key="s.id" :value="s.id">{{ s.nama }}</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Loading -->
        <div v-if="loading" class="flex items-center justify-center py-20">
            <svg class="animate-spin h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
            </svg>
        </div>

        <!-- Empty state -->
        <div v-else-if="!chartData" class="bg-surface-card rounded-2xl shadow-sm ring-1 ring-black/5 dark:ring-white/5 p-12 text-center">
            <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-primary/5 mb-4">
                <svg class="h-8 w-8 text-primary/40" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                </svg>
            </div>
            <p class="text-muted-color text-sm">Pilih rombel, siswa, dan semester untuk melihat grafik</p>
        </div>

        <!-- Chart content -->
        <template v-else>
            <!-- Student header -->
                <div class="bg-surface-card rounded-2xl shadow-sm ring-1 ring-black/5 dark:ring-white/5 p-5 gpu">
                    <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                        <span class="text-lg font-bold text-primary">
                            {{ chartData.student.nama.charAt(0) }}
                        </span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-color">{{ chartData.student.nama }}</h3>
                        <p class="text-sm text-muted-color">NIS: {{ chartData.student.nis }} · Semester {{ chartData.semester.nama }}</p>
                    </div>
                </div>
            </div>

            <!-- Stat cards -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-surface-card rounded-2xl shadow-sm ring-1 ring-black/5 dark:ring-white/5 p-4">
                    <p class="text-xs text-muted-color uppercase tracking-wider font-medium">Rata-rata</p>
                    <p class="text-2xl font-bold text-color mt-1">{{ chartData.stats.rata_rata }}</p>
                </div>
                <div class="bg-surface-card rounded-2xl shadow-sm ring-1 ring-black/5 dark:ring-white/5 p-4">
                    <p class="text-xs text-muted-color uppercase tracking-wider font-medium">Tertinggi</p>
                    <p class="text-sm font-semibold text-color mt-1 truncate">{{ chartData.stats.tertinggi?.nama }}</p>
                    <p class="text-lg font-bold text-green-500">{{ chartData.stats.tertinggi?.nilai }}</p>
                </div>
                <div class="bg-surface-card rounded-2xl shadow-sm ring-1 ring-black/5 dark:ring-white/5 p-4">
                    <p class="text-xs text-muted-color uppercase tracking-wider font-medium">Terendah</p>
                    <p class="text-sm font-semibold text-color mt-1 truncate">{{ chartData.stats.terendah?.nama }}</p>
                    <p class="text-lg font-bold text-red-500">{{ chartData.stats.terendah?.nilai }}</p>
                </div>
                <div class="bg-surface-card rounded-2xl shadow-sm ring-1 ring-black/5 dark:ring-white/5 p-4">
                    <p class="text-xs text-muted-color uppercase tracking-wider font-medium">Tuntas</p>
                    <p class="text-2xl font-bold text-color mt-1">{{ chartData.stats.tuntas }}/{{ chartData.stats.total }}</p>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-surface-card rounded-2xl shadow-sm ring-1 ring-black/5 dark:ring-white/5 p-6">
                    <h3 class="text-sm font-semibold text-color mb-4">Perbandingan Nilai Akhir per Mata Pelajaran</h3>
                    <div class="h-[320px]">
                        <StudentScoreLineChart :subjects="chartData.subjects" :kkm="defaultKkm" />
                    </div>
                </div>
                <div class="bg-surface-card rounded-2xl shadow-sm ring-1 ring-black/5 dark:ring-white/5 p-6">
                    <h3 class="text-sm font-semibold text-color mb-4">Ringkasan Capaian</h3>
                    <div class="h-[260px]">
                        <ScoreDonutChart :subjects="chartData.subjects" :rata-rata="chartData.stats.rata_rata" />
                    </div>
                    <hr class="my-4 border-border">
                    <div class="space-y-2 max-h-[160px] overflow-y-auto">
                        <div v-for="(s, i) in chartData.subjects" :key="i"
                            class="flex items-center justify-between text-sm py-1">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-2.5 h-2.5 rounded-full shrink-0"
                                    :style="{ backgroundColor: ['#3b82f6','#22c55e','#f59e0b','#ef4444','#8b5cf6','#14b8a6','#f97316','#6366f1','#ec4899','#06b6d4'][i % 10] }">
                                </span>
                                <span class="text-color truncate">{{ s.nama }}</span>
                            </div>
                            <div class="flex items-center gap-2 shrink-0 ml-3">
                                <span class="font-semibold text-color">{{ s.nilai_akhir }}</span>
                                <span :class="['text-[11px] px-1.5 py-0.5 rounded font-medium', s.tuntas ? 'bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400' : 'bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400']">
                                    {{ s.predikat }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <!-- Hidden select for PrimeVue style fallback -->
        <select class="hidden"></select>
    </div>
</template>
