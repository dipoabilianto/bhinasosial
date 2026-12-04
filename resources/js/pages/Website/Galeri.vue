<script setup>
import WebsiteLayout from '@/layouts/WebsiteLayout.vue';
import Image from 'primevue/image';
import Galleria from 'primevue/galleria';
import { ref } from 'vue';

defineOptions({ layout: WebsiteLayout });

const props = defineProps({
    galleries: Object,
});

const activeGallery = ref(null);
const activeImages = ref([]);

const openGallery = (gallery) => {
    activeGallery.value = gallery;
    activeImages.value = gallery.items?.map(i => ({ itemImageSrc: '/storage/' + i.image, thumbnailImageSrc: '/storage/' + i.image, alt: i.caption, title: i.caption })) || [];
};
const closeGallery = () => {
    activeGallery.value = null;
    activeImages.value = [];
};
</script>

<template>
    <div class="max-w-7xl mx-auto px-4 py-10">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold">Galeri</h1>
            <p class="text-text-secondary mt-2">Dokumentasi kegiatan sekolah</p>
        </div>

        <div v-if="!galleries?.data?.length" class="text-center py-20 text-text-secondary">
            <i class="pi pi-images text-4xl mb-3"></i>
            <p>Belum ada galeri.</p>
        </div>

        <div v-else class="grid md:grid-cols-3 gap-6">
            <div v-for="gallery in galleries.data" :key="gallery.id"
                class="bg-surface-card rounded-xl border border-border/50 overflow-hidden hover:shadow-md transition-shadow cursor-pointer"
                @click="openGallery(gallery)">
                <Image v-if="gallery.cover_img" :src="'/storage/' + gallery.cover_img" alt="cover" class="w-full h-48 object-cover" preview />
                <div v-else class="w-full h-48 bg-surface-ground flex items-center justify-center">
                    <i class="pi pi-image text-3xl text-muted-color"></i>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold">{{ gallery.judul }}</h3>
                    <p v-if="gallery.deskripsi" class="text-sm text-text-secondary mt-1 line-clamp-2">{{ gallery.deskripsi }}</p>
                    <p class="text-xs text-text-secondary mt-2">{{ gallery.items?.length || 0 }} gambar</p>
                </div>
            </div>
        </div>

        <!-- Galleria overlay -->
        <Galleria v-if="activeGallery" :value="activeImages" :numVisible="5" containerStyle="max-width: 800px" :circular="true" :autoPlay="true" :transitionInterval="3000" :showThumbnails="false" :showIndicators="true" :showItemNavigators="true" @hide="closeGallery" />
    </div>
</template>
