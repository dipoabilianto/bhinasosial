<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

const progress = ref(0);

function updateProgress() {
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    progress.value = docHeight > 0 ? Math.min((scrollTop / docHeight) * 100, 100) : 0;
}

onMounted(() => {
    window.addEventListener('scroll', updateProgress, { passive: true });
});

onUnmounted(() => {
    window.removeEventListener('scroll', updateProgress);
});
</script>

<template>
    <div class="fixed top-0 left-0 right-0 z-[60] h-0.5 bg-gray-200 dark:bg-gray-800">
        <div
            class="h-full transition-[width] duration-150 ease-out"
            :style="{ width: progress + '%', background: 'linear-gradient(90deg, var(--website-primary, #2563eb), var(--website-accent, #06b6d4))' }"
        />
    </div>
</template>
