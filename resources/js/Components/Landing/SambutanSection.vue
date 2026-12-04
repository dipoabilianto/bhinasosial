<script setup>
import { ref, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useScrollReveal } from '@/composables/useScrollReveal';

const page = usePage();
const school = page.props.school;

const { reveal, revealFrom } = useScrollReveal();
const sectionRef = ref(null);
const imageRef = ref(null);
const textRef = ref(null);

onMounted(() => {
    reveal(sectionRef.value);
    revealFrom(imageRef.value, 'left');
    revealFrom(textRef.value, 'right');
});
</script>

<template>
    <section v-if="school?.visi || school?.misi" ref="sectionRef"
        class="py-20 sm:py-28 bg-white dark:bg-gray-900" aria-label="Sambutan Kepala Sekolah">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <!-- Image -->
                <div ref="imageRef" class="relative">
                    <div class="relative rounded-2xl overflow-hidden shadow-xl aspect-[4/5]">
                        <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 flex items-center justify-center">
                            <svg class="w-24 h-24 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </div>
                    </div>
                    <!-- Decorative -->
                    <div class="absolute -bottom-4 -right-4 w-24 h-24 rounded-2xl -z-10"
                        :style="{ background: 'color-mix(in srgb, var(--website-primary, #2563eb) 15%, transparent)' }" />
                </div>

                <!-- Text -->
                <div ref="textRef">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium mb-6 bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                        Sambutan Kepala Sekolah
                    </div>

                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight mb-6">
                        {{ school?.kepala_sekolah || 'Kepala Sekolah' }}
                    </h2>

                    <div v-if="school?.visi" class="mb-6">
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">Visi</h3>
                        <p class="text-base sm:text-lg text-gray-600 dark:text-gray-300 leading-relaxed italic">
                            "{{ school.visi }}"
                        </p>
                    </div>

                    <div v-if="school?.misi" class="mb-8">
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">Misi</h3>
                        <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed whitespace-pre-line">
                            {{ school.misi }}
                        </p>
                    </div>

                    <a href="/profil"
                        class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium rounded-xl text-white shadow-sm hover:shadow-md transition-all duration-200"
                        :style="{ background: 'var(--website-primary, #2563eb)' }">
                        Profil Sekolah
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>
