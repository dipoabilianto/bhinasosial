<script setup>
import { ref, onMounted } from 'vue';
import { useScrollReveal } from '@/composables/useScrollReveal';

const props = defineProps({
    testimonials: { type: Array, default: () => [] },
});

const { reveal } = useScrollReveal();
const sectionRef = ref(null);
const current = ref(0);

function prev() {
    current.value = (current.value - 1 + props.testimonials.length) % props.testimonials.length;
}
function next() {
    current.value = (current.value + 1) % props.testimonials.length;
}

onMounted(() => {
    if (sectionRef.value) reveal(sectionRef.value);
});
</script>

<template>
    <section v-if="testimonials?.length" ref="sectionRef"
        class="py-20 sm:py-28" aria-label="Testimoni Alumni">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium mb-4 bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                    Alumni
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight mb-3">
                    Apa Kata Alumni
                </h2>
                <p class="text-gray-500 dark:text-gray-400">
                    Testimoni dari para alumni yang telah merasakan pendidikan di SMK Bhina Sosial
                </p>
            </div>

            <div class="max-w-3xl mx-auto">
                <div v-for="(t, i) in testimonials" :key="t.id"
                    class="transition-all duration-500 ease-in-out"
                    :class="i === current ? 'block' : 'hidden'">
                    <div class="text-center">
                        <div class="w-16 h-16 rounded-full mx-auto mb-6 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 flex items-center justify-center overflow-hidden shadow-sm">
                            <svg class="w-8 h-8 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </div>
                        <svg class="w-8 h-8 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M4.583 17.321C3.553 16.227 3 15 3 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311C9.591 11.69 11 13.192 11 15c0 1.933-1.567 3.5-3.5 3.5-1.271 0-2.404-.655-2.917-1.179zm10 0C13.553 16.227 13 15 13 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311C19.591 11.69 21 13.192 21 15c0 1.933-1.567 3.5-3.5 3.5-1.271 0-2.404-.655-2.917-1.179z" />
                        </svg>
                        <p class="text-base sm:text-lg text-gray-600 dark:text-gray-300 leading-relaxed italic mb-6 max-w-xl mx-auto">
                            "{{ t.testimoni }}"
                        </p>
                        <div class="font-semibold text-gray-900 dark:text-white">
                            {{ t.student?.nama_lengkap || 'Alumni' }}
                        </div>
                        <div class="text-sm text-gray-400 dark:text-gray-500 mt-0.5">
                            {{ t.instansi || 'Lulusan ' + (t.tahun_lulus || '') }}
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <div v-if="testimonials.length > 1" class="flex items-center justify-center gap-4 mt-8">
                    <button @click="prev"
                        class="w-10 h-10 rounded-xl border border-gray-200 dark:border-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                        aria-label="Sebelumnya">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                    </button>
                    <div class="flex gap-2">
                        <button v-for="(_, i) in testimonials" :key="i"
                            @click="current = i"
                            class="w-2 h-2 rounded-full transition-all duration-300"
                            :class="i === current ? 'w-6 bg-gray-900 dark:bg-white' : 'bg-gray-300 dark:bg-gray-600 hover:bg-gray-400'"
                            :aria-label="'Testimoni ' + (i + 1)" />
                    </div>
                    <button @click="next"
                        class="w-10 h-10 rounded-xl border border-gray-200 dark:border-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                        aria-label="Selanjutnya">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>
