<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useScrollReveal } from '@/composables/useScrollReveal';

const { reveal } = useScrollReveal();
const sectionRef = ref(null);

const page = usePage();
const school = page.props.school;

// Countdown to PPDB (example: next month)
const targetDate = computed(() => {
    const d = new Date();
    d.setMonth(d.getMonth() + 1);
    d.setDate(15);
    return d;
});

const countdown = ref({ days: 0, hours: 0, minutes: 0, seconds: 0 });
let timer = null;

function updateCountdown() {
    const diff = targetDate.value - new Date();
    if (diff <= 0) return;
    countdown.value = {
        days: Math.floor(diff / (1000 * 60 * 60 * 24)),
        hours: Math.floor((diff / (1000 * 60 * 60)) % 24),
        minutes: Math.floor((diff / (1000 * 60)) % 60),
        seconds: Math.floor((diff / 1000) % 60),
    };
}

onMounted(() => {
    updateCountdown();
    timer = setInterval(updateCountdown, 1000);
    if (sectionRef.value) reveal(sectionRef.value);
});

onUnmounted(() => {
    if (timer) clearInterval(timer);
});
</script>

<template>
    <section v-if="school?.google_maps" ref="sectionRef"
        class="py-20 sm:py-28 bg-white dark:bg-gray-900" aria-label="Agenda dan Lokasi">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <!-- Countdown -->
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium mb-4 bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                        PPDB {{ new Date().getFullYear() + 1 }}
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight mb-4">
                        Segera Dibuka
                    </h2>
                    <p class="text-gray-500 dark:text-gray-400 mb-8">
                        Penerimaan Peserta Didik Baru tahun ajaran {{ new Date().getFullYear() + 1 }}/{{ new Date().getFullYear() + 2 }}
                    </p>

                    <div class="flex gap-4 sm:gap-6 mb-8">
                        <div v-for="(val, label) in countdown" :key="label"
                            class="text-center">
                            <div class="w-16 sm:w-20 h-16 sm:h-20 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200/50 dark:border-gray-800/50 flex items-center justify-center shadow-sm">
                                <span class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white tabular-nums">
                                    {{ String(val).padStart(2, '0') }}
                                </span>
                            </div>
                            <div class="text-xs text-gray-400 dark:text-gray-500 mt-1.5 capitalize">{{ label }}</div>
                        </div>
                    </div>

                    <a href="/ppdb"
                        class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold rounded-xl text-white shadow-sm hover:shadow-md transition-all duration-200"
                        :style="{ background: 'var(--website-primary, #2563eb)' }">
                        Daftar Sekarang
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>

                <!-- Map -->
                <div v-if="school.google_maps" class="relative">
                    <div class="aspect-[4/3] rounded-2xl overflow-hidden shadow-lg border border-gray-200/50 dark:border-gray-800/50">
                        <iframe
                            :src="school.google_maps"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Lokasi Sekolah"
                        />
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
