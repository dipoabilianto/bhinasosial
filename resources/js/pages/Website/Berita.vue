<script setup>
import { router } from '@inertiajs/vue3';
import WebsiteLayout from '@/layouts/WebsiteLayout.vue';

defineOptions({ layout: WebsiteLayout });

defineProps({
    posts: Object,
});
</script>

<template>
    <div class="max-w-7xl mx-auto px-4 py-10">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold">Berita</h1>
            <p class="text-text-secondary mt-2">Informasi terbaru dari sekolah</p>
        </div>

        <div v-if="!posts?.data?.length" class="text-center py-20 text-text-secondary">
            <i class="pi pi-info-circle text-4xl mb-3"></i>
            <p>Belum ada berita.</p>
        </div>

        <div v-else class="grid md:grid-cols-3 gap-6">
            <div v-for="post in posts.data" :key="post.id"
                class="bg-surface-card rounded-xl border border-border/50 overflow-hidden hover:shadow-md transition-shadow duration-200 cursor-pointer group"
                @click="router.get(`/berita/${post.slug}`)">
                <div class="h-44 bg-primary/5 flex items-center justify-center">
                    <i class="pi pi-image text-4xl text-primary/30"></i>
                </div>
                <div class="p-5">
                    <div class="flex items-center gap-2 mb-2">
                        <span v-if="post.kategori" class="text-xs font-medium bg-primary/10 text-primary px-2 py-0.5 rounded-full">{{ post.kategori }}</span>
                        <span class="text-xs text-text-secondary">{{ new Date(post.publish_at).toLocaleDateString('id-ID') }}</span>
                    </div>
                    <h3 class="font-semibold group-hover:text-primary transition-colors line-clamp-2">{{ post.judul }}</h3>
                </div>
            </div>
        </div>

        <div v-if="posts?.meta?.last_page > 1" class="flex justify-center gap-2 mt-10">
            <button v-for="page in posts.meta.last_page" :key="page"
                class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors"
                :class="page === posts.meta.current_page ? 'bg-primary text-primary-contrast' : 'bg-surface-card border border-border/50 hover:bg-surface-hover'"
                @click="router.get(`/berita?page=${page}`, { preserveState: true })">
                {{ page }}
            </button>
        </div>
    </div>
</template>
