<script setup>
import { computed, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { Head } from '@inertiajs/vue3';
import Navbar from '@/Components/Landing/Navbar.vue';
import ScrollProgress from '@/Components/Landing/ScrollProgress.vue';
import FooterSection from '@/Components/Landing/FooterSection.vue';

const page = usePage();
const school = page.props.school;
const websiteColors = page.props.websiteColors;

const seo = computed(() => page.props.seo || {});

onMounted(() => {
    const html = document.documentElement;
    const darkMode = websiteColors?.dark_mode === '1'
        || localStorage.getItem('theme') === 'dark';
    if (darkMode) {
        html.classList.add('p-dark');
        html.style.colorScheme = 'dark';
    } else {
        html.classList.remove('p-dark');
        html.style.colorScheme = 'light';
    }

    if (websiteColors) {
        const root = document.documentElement;
        root.style.setProperty('--website-primary', websiteColors.primary || '#2563eb');
        root.style.setProperty('--website-secondary', websiteColors.secondary || '#7c3aed');
        root.style.setProperty('--website-accent', websiteColors.accent || '#06b6d4');
    }
});
</script>

<template>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100 transition-colors duration-300">
        <ScrollProgress />
        <Navbar />

        <main>
            <slot />
        </main>

        <FooterSection />
    </div>

    <Head>
        <title>{{ seo?.meta_title || school?.nama_sekolah || 'Bhina Sosial' }}</title>
        <meta name="description" :content="seo?.meta_description || school?.nama_sekolah || ''" />
        <meta property="og:title" :content="seo?.meta_title || school?.nama_sekolah || 'Bhina Sosial'" />
        <meta property="og:description" :content="seo?.meta_description || ''" />
        <meta v-if="seo?.og_image" property="og:image" :content="seo.og_image" />
        <meta property="og:type" content="website" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" :content="seo?.meta_title || school?.nama_sekolah || 'Bhina Sosial'" />
        <meta v-if="seo?.og_image" name="twitter:image" :content="seo.og_image" />
        <link rel="canonical" :href="`https://smkbhinasosial.sch.id${$page.url}`" />
    </Head>
</template>
