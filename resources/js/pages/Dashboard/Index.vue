<script setup>
import { usePage, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import DashboardLayout from '@/layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    stats: Object,
    announcements: Array,
    studyGroupStats: Array,
    averageScores: Array,
    recentActivities: Array,
});

const timeAgo = (date) => {
    const diff = Date.now() - new Date(date).getTime();
    const mins = Math.floor(diff / 60000);
    if (mins < 1) return 'Baru saja';
    if (mins < 60) return mins + ' menit lalu';
    const hours = Math.floor(mins / 60);
    if (hours < 24) return hours + ' jam lalu';
    const days = Math.floor(hours / 24);
    if (days < 7) return days + ' hari lalu';
    return new Date(date).toLocaleDateString('id-ID');
};

const user = usePage().props.auth?.user;

const navigateTo = (path) => router.visit(path);

const maxScore = computed(() => {
    if (!props.averageScores?.length) return 100;
    return Math.max(...props.averageScores.map(s => s.rata_rata), 100);
});
</script>

<template>
    <div class="space-y-6">
        <div class="bg-gradient-to-br from-primary/5 to-primary/[0.02] rounded-xl border border-border/50 p-6">
            <h1 class="text-2xl font-bold text-color">Selamat datang, {{ user?.name || 'User' }}!</h1>
            <p class="text-text-secondary mt-1">Berikut ringkasan data akademik.</p>
        </div>

        <!-- Stat cards -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div @click="navigateTo('/teachers')" class="bg-surface-card rounded-xl border border-border p-4 card-hover shadow-card cursor-pointer gpu">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-primary/10 rounded-lg flex items-center justify-center shrink-0">
                        <i class="pi pi-users text-primary text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-muted-color uppercase tracking-wider truncate">Guru</p>
                        <p class="text-xl font-bold text-color">{{ stats?.total_guru ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div @click="navigateTo('/students')" class="bg-surface-card rounded-xl border border-border p-4 card-hover shadow-card cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-green-500/10 rounded-lg flex items-center justify-center shrink-0">
                        <i class="pi pi-user text-green-600 text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-muted-color uppercase tracking-wider truncate">Siswa</p>
                        <p class="text-xl font-bold text-color">{{ stats?.total_siswa ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div @click="navigateTo('/academic/study-groups')" class="bg-surface-card rounded-xl border border-border p-4 card-hover shadow-card cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-orange-500/10 rounded-lg flex items-center justify-center shrink-0">
                        <i class="pi pi-building text-orange-600 text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-muted-color uppercase tracking-wider truncate">Rombel</p>
                        <p class="text-xl font-bold text-color">{{ stats?.total_kelas ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div @click="navigateTo('/subjects')" class="bg-surface-card rounded-xl border border-border p-4 card-hover shadow-card cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-purple-500/10 rounded-lg flex items-center justify-center shrink-0">
                        <i class="pi pi-book text-purple-600 text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-muted-color uppercase tracking-wider truncate">Mapel</p>
                        <p class="text-xl font-bold text-color">{{ stats?.total_mapel ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div @click="navigateTo('/departments')" class="bg-surface-card rounded-xl border border-border p-4 card-hover shadow-card cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-amber-500/10 rounded-lg flex items-center justify-center shrink-0">
                        <i class="pi pi-sitemap text-amber-600 text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-muted-color uppercase tracking-wider truncate">Jurusan</p>
                        <p class="text-xl font-bold text-color">{{ stats?.total_jurusan ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div @click="navigateTo('/academic-years')" class="bg-surface-card rounded-xl border border-border p-4 card-hover shadow-card cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-sky-500/10 rounded-lg flex items-center justify-center shrink-0">
                        <i class="pi pi-calendar text-sky-600 text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-muted-color uppercase tracking-wider truncate">T.Ajaran</p>
                        <p class="text-xl font-bold text-color">{{ stats?.total_tahun_ajar ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail stats + activity -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left: Study group stats + Score averages -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Siswa per tingkat -->
                <div v-if="studyGroupStats?.length" class="bg-surface-card rounded-xl border border-border p-5">
                    <h3 class="text-sm font-semibold text-color mb-4 flex items-center gap-2">
                        <i class="pi pi-users text-primary"></i> Sebaran Siswa per Tingkat
                    </h3>
                    <div class="space-y-3">
                        <div v-for="item in studyGroupStats" :key="item.tingkat">
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-color font-medium">{{ item.tingkat }}</span>
                                <span class="text-muted-color text-xs">{{ item.siswa }} siswa ({{ item.rombel }} rombel)</span>
                            </div>
                            <div class="w-full bg-surface rounded-full h-2 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-primary to-primary/60 transition-[width] duration-700 ease-out"
                                    :style="{ width: `${(item.siswa / Math.max(...studyGroupStats.map(s => s.siswa), 1)) * 100}%` }">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rata-rata nilai per mapel -->
                <div v-if="averageScores?.length" class="bg-surface-card rounded-xl border border-border p-5">
                    <h3 class="text-sm font-semibold text-color mb-4 flex items-center gap-2">
                        <i class="pi pi-chart-bar text-primary"></i> Rata-rata Nilai per Mata Pelajaran
                    </h3>
                    <div class="space-y-2.5">
                        <div v-for="(item, i) in averageScores.slice(0, 8)" :key="i">
                            <div class="flex items-center justify-between text-sm mb-0.5">
                                <span class="text-color truncate mr-3">{{ item.nama }}</span>
                                <span class="text-muted-color text-xs font-medium shrink-0">{{ item.rata_rata }}</span>
                            </div>
                            <div class="w-full bg-surface rounded-full h-1.5 overflow-hidden">
                                <div class="h-full rounded-full transition-[width] duration-700 ease-out"
                                    :class="item.rata_rata >= 75 ? 'bg-green-500' : 'bg-red-500'"
                                    :style="{ width: `${(item.rata_rata / maxScore) * 100}%` }">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Recent activity + Announcements -->
            <div class="space-y-6">
                <!-- Aktivitas terbaru -->
                <div class="bg-surface-card rounded-xl border border-border overflow-hidden">
                    <div class="px-5 py-3 border-b border-border/50 font-semibold text-sm flex items-center gap-2">
                        <i class="pi pi-history text-primary"></i> Aktivitas Terbaru
                    </div>
                    <div v-if="recentActivities?.length" class="divide-y divide-border/50">
                        <div v-for="(a, i) in recentActivities" :key="i"
                            class="px-5 py-3 hover:bg-surface-ground/50 transition-colors duration-150">
                            <p class="text-sm text-color line-clamp-2">{{ a.description }}</p>
                            <p class="text-xs text-muted-color mt-1">
                                <span>{{ a.causer_name }}</span>
                                <span class="mx-1">·</span>
                                <span>{{ timeAgo(a.created_at) }}</span>
                            </p>
                        </div>
                    </div>
                    <div v-else class="px-5 py-8 text-center text-sm text-muted-color">
                        Belum ada aktivitas
                    </div>
                </div>

                <!-- Pengumuman -->
                <div v-if="announcements?.length" class="bg-surface-card rounded-xl border border-border overflow-hidden">
                    <div class="px-5 py-3 border-b border-border/50 font-semibold text-sm flex items-center gap-2">
                        <i class="pi pi-megaphone text-primary"></i> Pengumuman
                    </div>
                    <div v-for="(a, i) in announcements" :key="a.id"
                        class="px-5 py-3 border-b border-border/50 last:border-0 hover:bg-surface-ground/50 transition-colors duration-150">
                        <p class="font-medium text-sm text-color">{{ a.judul }}</p>
                        <p class="text-xs text-text-secondary mt-1 line-clamp-2">{{ a.konten }}</p>
                        <p class="text-xs text-muted-color mt-1">{{ timeAgo(a.published_at || a.created_at) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
