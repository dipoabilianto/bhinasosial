<script setup>
import { ref, onMounted } from 'vue';
import { useScrollReveal } from '@/composables/useScrollReveal';

const props = defineProps({
    galleries: { type: Array, default: () => [] },
});

const { reveal } = useScrollReveal();
const sectionRef = ref(null);

const videos = [
    { id: 'dQw4w9WgXcQ', title: 'Profil SMK Bhina Sosial' },
    { id: 'jNQXAC9IVRw', title: 'Kegiatan Belajar Mengajar' },
];

onMounted(() => {
    if (sectionRef.value) reveal(sectionRef.value);
});
</script>

<template>
    <section v-if="videos?.length" ref="sectionRef"
        class="py-20 sm:py-28 bg-white dark:bg-gray-900" aria-label="Video">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium mb-4 bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                    Multimedia
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight mb-3">
                    Video kegiatan
                </h2>
                <p class="text-gray-500 dark:text-gray-400">
                    Dokumentasi video kegiatan dan profil sekolah
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div v-for="video in videos" :key="video.id"
                    class="aspect-video rounded-2xl overflow-hidden shadow-sm border border-gray-200/50 dark:border-gray-800/50 bg-gray-100 dark:bg-gray-800">
                    <iframe
                        :src="'https://www.youtube.com/embed/' + video.id"
                        class="w-full h-full"
                        allowfullscreen
                        loading="lazy"
                        :title="video.title"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" />
                </div>
            </div>
        </div>
    </section>
</template>
