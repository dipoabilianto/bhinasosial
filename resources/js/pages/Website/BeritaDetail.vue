<script setup>
import { router } from '@inertiajs/vue3';
import WebsiteLayout from '@/layouts/WebsiteLayout.vue';

defineOptions({ layout: WebsiteLayout });

defineProps({
    post: Object,
});
</script>

<template>
    <div class="max-w-4xl mx-auto px-4 py-10">
        <button @click="router.get('/berita')"
            class="flex items-center gap-2 text-sm text-text-secondary hover:text-primary transition-colors mb-6">
            <i class="pi pi-arrow-left"></i>
            Kembali ke Berita
        </button>

        <article>
            <div class="flex items-center gap-3 mb-3">
                <span v-if="post.kategori" class="text-xs font-medium bg-primary/10 text-primary px-2 py-0.5 rounded-full">{{ post.kategori }}</span>
                <span class="text-sm text-text-secondary">{{ new Date(post.publish_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' }) }}</span>
            </div>

            <h1 class="text-3xl font-bold mb-4">{{ post.judul }}</h1>

            <div class="flex items-center gap-2 text-sm text-text-secondary mb-8">
                <i class="pi pi-user"></i>
                <span>{{ post.author?.name || 'Admin' }}</span>
            </div>

            <div class="h-64 bg-primary/5 rounded-xl flex items-center justify-center mb-8">
                <i class="pi pi-image text-5xl text-primary/30"></i>
            </div>

            <div class="prose prose-stone max-w-none leading-relaxed whitespace-pre-line">
                {{ post.konten }}
            </div>
        </article>
    </div>
</template>
