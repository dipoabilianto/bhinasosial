<script setup>
import { ref, onMounted } from 'vue';
import { useScrollReveal } from '@/composables/useScrollReveal';

const { reveal } = useScrollReveal();
const sectionRef = ref(null);

const requirements = [
    'Fotokopi Ijazah/SKL SMP/MTs',
    'Fotokopi KK & Akta Kelahiran',
    'Pas foto 3x4 (4 lembar)',
    'Fotokopi Kartu NISN',
    'Surat Keterangan Sehat',
];

onMounted(() => {
    if (sectionRef.value) reveal(sectionRef.value);
});
</script>

<template>
    <section ref="sectionRef"
        class="py-20 sm:py-28 bg-white dark:bg-gray-900" aria-label="PPDB">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl shadow-lg"
                :style="{ background: 'linear-gradient(135deg, var(--website-primary, #2563eb), var(--website-secondary, #7c3aed))' }">
                <!-- Decorative -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/3" />
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/3 -translate-x-1/4" />

                <div class="relative z-10 px-6 sm:px-12 lg:px-16 py-12 sm:py-16">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                        <div>
                            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium mb-4 bg-white/15 text-white border border-white/10">
                                PPDB {{ new Date().getFullYear() + 1 }}
                            </div>
                            <h2 class="text-3xl sm:text-4xl font-bold text-white leading-tight mb-4">
                                Daftar Sekarang!
                            </h2>
                            <p class="text-white/70 mb-6 max-w-md">
                                Bergabunglah bersama SMK Bhina Sosial. Raih masa depan cerah dengan pendidikan berkualitas dan link and match dengan industri.
                            </p>

                            <div class="space-y-3 mb-8">
                                <div v-for="req in requirements" :key="req"
                                    class="flex items-center gap-3 text-sm text-white/80">
                                    <svg class="w-4 h-4 text-green-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                    {{ req }}
                                </div>
                            </div>

                            <a href="/ppdb"
                                class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold rounded-xl bg-white text-gray-900 hover:bg-gray-100 shadow-sm hover:shadow-md transition-all duration-200">
                                Daftar PPDB
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>

                        <div class="hidden lg:flex justify-center">
                            <div class="w-48 h-48 rounded-3xl bg-white/10 backdrop-blur-sm border border-white/10 flex items-center justify-center">
                                <svg class="w-20 h-20 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
