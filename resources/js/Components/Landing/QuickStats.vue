<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useCountUp } from '@/composables/useCountUp';
import { useScrollReveal } from '@/composables/useScrollReveal';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
});

const { revealStagger } = useScrollReveal();
const sectionRef = ref(null);
const visible = ref(false);

const statsList = [
    { key: 'guru', label: 'Guru & Tenaga Pendidik', icon: 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z' },
    { key: 'siswa', label: 'Siswa Aktif', icon: 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z' },
    { key: 'jurusan', label: 'Program Keahlian', icon: 'M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342' },
    { key: 'prestasi', label: 'Total Prestasi', icon: 'M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z' },
    { key: 'alumni', label: 'Alumni', icon: 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
];

const itemsRef = ref([]);

onMounted(() => {
    if (sectionRef.value) {
        const observer = new IntersectionObserver(([entry]) => {
            if (entry.isIntersecting) {
                visible.value = true;
                observer.disconnect();
            }
        }, { threshold: 0.2 });
        observer.observe(sectionRef.value);
    }
});
</script>

<template>
    <section ref="sectionRef" class="relative -mt-16 z-20 pb-12" aria-label="Statistik Sekolah">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-3 sm:gap-4">
                <div v-for="(stat, i) in statsList" :key="stat.key"
                    :ref="el => itemsRef[i] = el"
                    :style="{ transitionDelay: `${i * 80}ms` }"
                    class="group relative overflow-hidden rounded-2xl bg-white dark:bg-gray-900 border border-gray-200/50 dark:border-gray-800/50 p-5 sm:p-6 text-center shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-0.5">
                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"
                        :style="{ background: 'linear-gradient(135deg, var(--website-primary), transparent)' }" />
                    <div class="relative">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center mx-auto mb-3"
                            :style="{ background: 'color-mix(in srgb, var(--website-primary, #2563eb) 10%, transparent)' }">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"
                                :style="{ color: 'var(--website-primary, #2563eb)' }">
                                <path stroke-linecap="round" stroke-linejoin="round" :d="stat.icon" />
                            </svg>
                        </div>
                        <div class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white mb-0.5 tabular-nums">
                            {{ stats[stat.key] || 0 }}
                        </div>
                        <div class="text-xs sm:text-sm text-gray-500 dark:text-gray-400">{{ stat.label }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
