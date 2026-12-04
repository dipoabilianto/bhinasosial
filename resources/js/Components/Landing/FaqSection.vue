<script setup>
import { ref, onMounted } from 'vue';
import { useScrollReveal } from '@/composables/useScrollReveal';

const props = defineProps({
    faqs: { type: Array, default: () => [] },
});

const { reveal } = useScrollReveal();
const sectionRef = ref(null);
const openIndex = ref(null);

function toggle(i) {
    openIndex.value = openIndex.value === i ? null : i;
}

onMounted(() => {
    if (sectionRef.value) reveal(sectionRef.value);
});
</script>

<template>
    <section v-if="faqs?.length" ref="sectionRef"
        class="py-20 sm:py-28" aria-label="FAQ">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium mb-4 bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                    Tanya Jawab
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight mb-3">
                    Pertanyaan Umum
                </h2>
                <p class="text-gray-500 dark:text-gray-400">
                    Temukan jawaban atas pertanyaan yang sering diajukan
                </p>
            </div>

            <div class="space-y-3">
                <div v-for="(faq, i) in faqs" :key="faq.id"
                    class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200/50 dark:border-gray-800/50 overflow-hidden transition-shadow duration-200 hover:shadow-sm">
                    <button @click="toggle(i)"
                        class="w-full flex items-center justify-between gap-4 px-5 sm:px-6 py-4 text-left focus:outline-none focus:ring-2 focus:ring-inset focus:ring-gray-300 dark:focus:ring-gray-600 rounded-2xl"
                        :aria-expanded="openIndex === i"
                        :aria-controls="'faq-answer-' + i">
                        <span class="font-medium text-sm sm:text-base text-gray-900 dark:text-white pr-2">{{ faq.pertanyaan }}</span>
                        <svg class="w-5 h-5 shrink-0 text-gray-400 transition-transform duration-200"
                            :class="openIndex === i ? 'rotate-180' : ''"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div v-if="openIndex === i" :id="'faq-answer-' + i"
                        class="px-5 sm:px-6 pb-4">
                        <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">{{ faq.jawaban }}</p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-8">
                <a href="/faq"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition-colors">
                    Lihat Semua FAQ
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>
</template>
