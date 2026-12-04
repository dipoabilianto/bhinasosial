<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { animate } from 'motion';

const props = defineProps({
    banners: { type: Array, default: () => [] },
});

const page = usePage();
const school = page.props.school;

const current = ref(0);
const isAnimating = ref(false);
let interval = null;

function goTo(index) {
    if (isAnimating.value) return;
    isAnimating.value = true;
    current.value = index;
    setTimeout(() => { isAnimating.value = false; }, 600);
}

function next() {
    if (props.banners.length < 2) return;
    goTo((current.value + 1) % props.banners.length);
}

onMounted(() => {
    if (props.banners?.length > 1) {
        interval = setInterval(next, 6000);
    }
});

onUnmounted(() => {
    if (interval) clearInterval(interval);
});

function bannerImage(banner) {
    if (banner.gambar) {
        return banner.gambar.startsWith('http') ? banner.gambar : '/storage/' + banner.gambar;
    }
    return null;
}
</script>

<template>
    <section class="relative h-[70vh] min-h-[500px] sm:min-h-[600px] lg:min-h-[85vh] overflow-hidden bg-gray-900" aria-label="Hero Banner">
        <!-- Slides -->
        <div v-for="(banner, i) in (banners?.length ? banners : [{ judul: school?.nama_sekolah || 'SMK Bhina Sosial', subjudul: 'Sekolah Menengah Kejuruan Unggulan', deskripsi: 'Mencetak generasi berkarakter, kompeten, dan berdaya saing global.', tombol_teks: 'Info PPDB', link: '/ppdb' }])" :key="i"
            class="absolute inset-0 transition-all duration-700 ease-in-out"
            :class="current === i ? 'opacity-100 scale-100' : 'opacity-0 scale-105'"
            :aria-hidden="current !== i">

            <!-- Background Image / Gradient -->
            <div v-if="bannerImage(banner)" class="absolute inset-0">
                <img :src="bannerImage(banner)" :alt="banner.judul"
                    class="w-full h-full object-cover"
                    loading="eager" />
                <div class="absolute inset-0 bg-gradient-to-r from-gray-900/80 via-gray-900/50 to-gray-900/30" />
            </div>
            <div v-else class="absolute inset-0 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900" />

            <!-- Decorative Elements -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute -top-40 -right-40 w-80 h-80 rounded-full opacity-20"
                    :style="{ background: 'radial-gradient(circle, var(--website-primary, #2563eb), transparent)' }" />
                <div class="absolute -bottom-40 -left-40 w-96 h-96 rounded-full opacity-10"
                    :style="{ background: 'radial-gradient(circle, var(--website-accent, #06b6d4), transparent)' }" />
            </div>

            <!-- Content -->
            <div class="relative z-10 h-full flex items-center">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                    <div class="max-w-2xl" :class="i % 2 === 0 ? '' : 'lg:ml-auto lg:text-right'">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium mb-6 bg-white/10 backdrop-blur-sm text-white/90 border border-white/10">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse" />
                            {{ school?.nama_sekolah || 'SMK Bhina Sosial' }}
                        </div>

                        <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-bold text-white leading-[1.1] tracking-tight mb-4"
                            :ref="(el) => { if (current === i && el) animate(el, { opacity: [0, 1], y: [30, 0] }, { duration: 0.6, delay: 0.1 }); }">
                            {{ banner.judul }}
                        </h1>

                        <p v-if="banner.subjudul"
                            class="text-lg sm:text-xl lg:text-2xl text-white/80 font-medium mb-3"
                            :ref="(el) => { if (current === i && el) animate(el, { opacity: [0, 1], y: [20, 0] }, { duration: 0.6, delay: 0.2 }); }">
                            {{ banner.subjudul }}
                        </p>

                        <p v-if="banner.deskripsi"
                            class="text-sm sm:text-base text-white/60 max-w-xl leading-relaxed mb-8"
                            :class="i % 2 === 0 ? '' : 'lg:ml-auto'"
                            :ref="(el) => { if (current === i && el) animate(el, { opacity: [0, 1], y: [20, 0] }, { duration: 0.6, delay: 0.3 }); }">
                            {{ banner.deskripsi }}
                        </p>

                        <div v-if="banner.link"
                            :ref="(el) => { if (current === i && el) animate(el, { opacity: [0, 1], y: [15, 0] }, { duration: 0.6, delay: 0.4 }); }"
                            :class="i % 2 === 0 ? '' : 'lg:flex lg:justify-end'">
                            <a :href="banner.link"
                                class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold rounded-xl text-white shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-105"
                                :style="{ background: 'var(--website-primary, #2563eb)' }">
                                {{ banner.tombol_teks || 'Selengkapnya' }}
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Dots -->
        <div v-if="banners?.length > 1"
            class="absolute bottom-8 left-0 right-0 flex justify-center gap-2 z-20">
            <button v-for="(_, i) in banners" :key="i"
                @click="goTo(i)"
                class="h-2 rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white/50"
                :class="current === i ? 'w-8 bg-white' : 'w-2 bg-white/40 hover:bg-white/60'"
                :aria-label="'Slide ' + (i + 1)" />
        </div>

        <!-- Arrows -->
        <button v-if="banners?.length > 1"
            @click="next"
            class="absolute right-4 sm:right-8 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white/10 backdrop-blur-sm border border-white/10 flex items-center justify-center text-white hover:bg-white/20 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-white/50"
            aria-label="Slide berikutnya">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m9 12.75 3 3m0 0 3-3m-3 3v-7.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
        </button>
    </section>
</template>
