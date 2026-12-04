<script setup>
import { defineAsyncComponent } from 'vue';
import WebsiteLayout from '@/layouts/WebsiteLayout.vue';

defineOptions({ layout: WebsiteLayout });

const props = defineProps({
    banners: Array,
    stats: Object,
    departments: Array,
    latestPosts: Array,
    achievements: Array,
    galleries: Array,
    faqs: Array,
    advantages: Array,
    testimonials: Array,
    teachers: Array,
    menus: Array,
});

const HeroSection = defineAsyncComponent(() => import('@/Components/Landing/HeroSection.vue'));
const QuickStats = defineAsyncComponent(() => import('@/Components/Landing/QuickStats.vue'));
const SambutanSection = defineAsyncComponent(() => import('@/Components/Landing/SambutanSection.vue'));
const ProgramKeahlian = defineAsyncComponent(() => import('@/Components/Landing/ProgramKeahlian.vue'));
const KeunggulanSection = defineAsyncComponent(() => import('@/Components/Landing/KeunggulanSection.vue'));
const BeritaSection = defineAsyncComponent(() => import('@/Components/Landing/BeritaSection.vue'));
const AgendaSection = defineAsyncComponent(() => import('@/Components/Landing/AgendaSection.vue'));
const PrestasiSection = defineAsyncComponent(() => import('@/Components/Landing/PrestasiSection.vue'));
const GuruSection = defineAsyncComponent(() => import('@/Components/Landing/GuruSection.vue'));
const GaleriSection = defineAsyncComponent(() => import('@/Components/Landing/GaleriSection.vue'));
const VideoSection = defineAsyncComponent(() => import('@/Components/Landing/VideoSection.vue'));
const TestimoniSection = defineAsyncComponent(() => import('@/Components/Landing/TestimoniSection.vue'));
const PpdbSection = defineAsyncComponent(() => import('@/Components/Landing/PpdbSection.vue'));
const FaqSection = defineAsyncComponent(() => import('@/Components/Landing/FaqSection.vue'));
</script>

<template>
    <div>
        <HeroSection :banners="banners" />
        <QuickStats :stats="stats" />
        <SambutanSection />
        <ProgramKeahlian :departments="departments" />
        <KeunggulanSection :advantages="advantages" />
        <BeritaSection :posts="latestPosts" />
        <AgendaSection />
        <PrestasiSection :achievements="achievements" />
        <GuruSection :teachers="teachers" />
        <GaleriSection :galleries="galleries" />
        <VideoSection :galleries="galleries" />
        <TestimoniSection :testimonials="testimonials" />
        <PpdbSection />
        <FaqSection :faqs="faqs" />
    </div>
</template>
