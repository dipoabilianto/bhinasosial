<script setup>
import { ref, onMounted } from 'vue';
import { useScrollReveal } from '@/composables/useScrollReveal';

const props = defineProps({
    posts: { type: Array, default: () => [] },
});

const { reveal, revealStagger } = useScrollReveal();
const sectionRef = ref(null);
const cardsRef = ref([]);

function formatDate(date) {
    if (!date) return '';
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric', month: 'long', year: 'numeric',
    });
}

const categoryStyles = {
    Kegiatan: 'bg-blue-50 text-blue-600 dark:bg-blue-900/20 dark:text-blue-400',
    Prestasi: 'bg-amber-50 text-amber-600 dark:bg-amber-900/20 dark:text-amber-400',
    Akademik: 'bg-green-50 text-green-600 dark:bg-green-900/20 dark:text-green-400',
    Pengumuman: 'bg-purple-50 text-purple-600 dark:bg-purple-900/20 dark:text-purple-400',
};

onMounted(() => {
    if (sectionRef.value) {
        revealStagger(cardsRef.value);
    }
});
</script>

<template>
    <section v-if="posts?.length" ref="sectionRef"
        class="py-20 sm:py-28" aria-label="Berita Terbaru">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4 mb-12">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium mb-4 bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                        Informasi Terkini
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight">
                        Berita Terbaru
                    </h2>
                </div>
                <a href="/berita"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition-colors shrink-0">
                    Lihat Semua
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <article v-for="(post, i) in posts" :key="post.id"
                    :ref="el => cardsRef[i] = el"
                    class="group rounded-2xl bg-white dark:bg-gray-900 border border-gray-200/50 dark:border-gray-800/50 overflow-hidden hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5">
                    <a :href="'/berita/' + post.slug" class="block">
                        <div class="aspect-[16/9] bg-gray-100 dark:bg-gray-800 overflow-hidden">
                            <div v-if="post.cover_img" class="w-full h-full bg-cover bg-center group-hover:scale-105 transition-transform duration-500"
                                :style="{ backgroundImage: 'url(' + (post.cover_img.startsWith('http') ? post.cover_img : '/storage/' + post.cover_img) + ')' }" />
                            <div v-else class="w-full h-full flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.41a2.25 2.25 0 0 1 3.182 0l2.909 2.91m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                </svg>
                            </div>
                        </div>
                        <div class="p-5 sm:p-6">
                            <div class="flex items-center gap-2 mb-3">
                                <span v-if="post.kategori"
                                    class="px-2 py-0.5 rounded-md text-[11px] font-medium"
                                    :class="categoryStyles[post.kategori] || 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400'">
                                    {{ post.kategori }}
                                </span>
                                <span class="text-xs text-gray-400 dark:text-gray-500">
                                    {{ formatDate(post.publish_at) }}
                                </span>
                            </div>
                            <h3 class="font-semibold text-gray-900 dark:text-white leading-snug mb-2 line-clamp-2 group-hover:text-gray-600 dark:group-hover:text-gray-300 transition-colors">
                                {{ post.judul }}
                            </h3>
                            <p class="text-xs text-gray-400 dark:text-gray-500">
                                Oleh {{ post.author?.name || 'Admin' }}
                            </p>
                        </div>
                    </a>
                </article>
            </div>
        </div>
    </section>
</template>
