<script setup>
import { ref, onMounted } from 'vue';
import { useScrollReveal } from '@/composables/useScrollReveal';

const props = defineProps({
    achievements: { type: Array, default: () => [] },
});

const { reveal } = useScrollReveal();
const sectionRef = ref(null);

onMounted(() => {
    if (sectionRef.value) reveal(sectionRef.value);
});
</script>

<template>
    <section v-if="achievements?.length" ref="sectionRef"
        class="py-20 sm:py-28 overflow-hidden" aria-label="Prestasi">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4 mb-12">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium mb-4 bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                        Prestasi
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight">
                        Prestasi Terkini
                    </h2>
                </div>
                <a href="/prestasi"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition-colors shrink-0">
                    Lihat Semua
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="flex gap-4 overflow-x-auto pb-4 snap-x snap-mandatory scrollbar-none -mx-4 px-4">
                <div v-for="ach in achievements" :key="ach.id"
                    class="snap-start shrink-0 w-[280px] sm:w-[320px]">
                    <div class="relative rounded-2xl bg-white dark:bg-gray-900 border border-gray-200/50 dark:border-gray-800/50 p-6 hover:shadow-md transition-all duration-300 h-full">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-4"
                            :style="{ background: 'linear-gradient(135deg, #f59e0b, #d97706)' }">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                            </svg>
                        </div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-amber-50 text-amber-600 dark:bg-amber-900/20 dark:text-amber-400">
                                {{ ach.tingkat || 'Umum' }}
                            </span>
                            <span v-if="ach.tahun" class="text-xs text-gray-400">{{ ach.tahun }}</span>
                        </div>
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-1">{{ ach.judul }}</h3>
                        <p v-if="ach.jenis" class="text-sm text-gray-500 dark:text-gray-400">{{ ach.jenis }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
