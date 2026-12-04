<script setup>
import { ref, onMounted } from 'vue';
import { useScrollReveal } from '@/composables/useScrollReveal';

const props = defineProps({
    galleries: { type: Array, default: () => [] },
});

const { reveal } = useScrollReveal();
const sectionRef = ref(null);
const lightboxOpen = ref(false);
const lightboxImage = ref('');

function openLightbox(url) {
    lightboxImage.value = url;
    lightboxOpen.value = true;
}

function closeLightbox() {
    lightboxOpen.value = false;
    lightboxImage.value = '';
}

function imageUrl(img) {
    if (!img) return null;
    return img.startsWith('http') ? img : '/storage/' + img;
}

const allItems = ref([]);

onMounted(() => {
    if (sectionRef.value) reveal(sectionRef.value);
    const items = [];
    props.galleries?.forEach(g => {
        g.items?.forEach(item => {
            items.push({ image: item.image, caption: item.caption || g.judul });
        });
    });
    allItems.value = items.slice(0, 12);
});
</script>

<template>
    <section v-if="allItems?.length" ref="sectionRef"
        class="py-20 sm:py-28" aria-label="Galeri">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4 mb-12">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium mb-4 bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                        Dokumentasi
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight">
                        Galeri Foto
                    </h2>
                </div>
                <a href="/galeri"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition-colors shrink-0">
                    Lihat Semua
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                <div v-for="(item, i) in allItems" :key="i"
                    class="relative aspect-square rounded-xl overflow-hidden cursor-pointer group"
                    :class="i === 0 ? 'sm:col-span-2 sm:row-span-2' : ''"
                    @click="openLightbox(imageUrl(item.image))">
                    <img v-if="imageUrl(item.image)"
                        :src="imageUrl(item.image)"
                        :alt="item.caption || 'Foto galeri'"
                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                        loading="lazy" />
                    <div v-else class="w-full h-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.41a2.25 2.25 0 0 1 3.182 0l2.909 2.91m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                    </div>
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-colors duration-300 flex items-center justify-center">
                        <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z M10.5 7.5v6m3-3h-6" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lightbox -->
        <Teleport to="body">
            <div v-if="lightboxOpen"
                class="fixed inset-0 z-[100] bg-black/90 flex items-center justify-center p-4"
                @click.self="closeLightbox"
                role="dialog"
                aria-modal="true"
                aria-label="Pratinjau gambar">
                <button @click="closeLightbox"
                    class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors"
                    aria-label="Tutup">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
                <img v-if="lightboxImage" :src="lightboxImage" alt="Pratinjau"
                    class="max-w-full max-h-[90vh] object-contain rounded-2xl shadow-2xl" />
            </div>
        </Teleport>
    </section>
</template>
